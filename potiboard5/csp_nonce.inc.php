<?php
//Petit Note (c)さとぴあ @satopian 2021-2026 MIT License
//https://paintbbs.sakura.ne.jp/
$csp_nonce_inc_ver = 20261220;
class CSP_Nonce
{
	var bool $use_csp_nonce;
	var array $csp_allow_hosts;
	function __construct()
	{
		global $csp_allow_hosts;

		$this->use_csp_nonce = USE_CSP_NONCE;
		$this->csp_allow_hosts = $csp_allow_hosts ?? [];
	}

	/**
	 * nonceを作成
	 * @return string
	 */
	private static function get_nonce(): string
	{
		$csp_nonce = bin2hex(random_bytes(16));
		return h($csp_nonce);
	}

	/**
	 * CSP(Content-Security-Policy)ヘッダを出力し、インラインスクリプト用のnonceを返す
	 *
	 * $use_csp_nonce が false の時は何も出力せず、空文字を返す。
	 * nonceは1回のアクセスにつき1回だけ作り、以降は同じ値を返す。
	 * $csp_allow_hosts に書いた外部ホストは、script-src に追加で許可する。
	 *
	 * @return string nonce。CSPを使わない時は空文字
	 */
	public function csp_nonce(): string
	{

		// 設定でオフなら、ヘッダを出さずに終わる
		if (!($this->use_csp_nonce ?? false)) {
			return '';
		}

		// nonceは最初の1回だけ作って、以降は同じ値を使い回す
		static $csp_nonce = null;
		if ($csp_nonce === null) {
			$csp_nonce = $this->get_nonce();
		}

		// 許可リスト部分(形式が正しいものだけ)
		// ドメイン名末尾の`/`は自動的に除去される
		$allow_sources_array = [];
		foreach ($this->csp_allow_hosts as $host) {
			$host = rtrim(trim((string)$host), '/');
			if ($this->is_valid_csp_host($host)) {
				$allow_sources_array[] = $host;
			}
		}
		$allow = !empty($allow_sources_array) ? ' ' . implode(' ', $allow_sources_array) : '';
		header("Content-Security-Policy: script-src 'self' 'nonce-{$csp_nonce}'{$allow}; base-uri 'none'; object-src 'none'", false);

		return $csp_nonce;
	}

	/**
	 * 許可リストの1件が、正しいホスト形式かを判定する
	 *
	 * 正しい例: https://www.googletagmanager.com
	 *           https://*.google-analytics.com
	 * 正しくない例: https以外、空白・;・,・改行を含むもの
	 *
	 * @param string $host
	 * @return bool
	 */
	private function is_valid_csp_host(string $host): bool
	{
		return preg_match('#^https://(\*\.)?[a-z0-9.-]+(:\d+)?\z#i', $host) === 1;
	}
}

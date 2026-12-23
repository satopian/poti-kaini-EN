<?php
// Mastodon、misskey等の分散型SNSへ記事を共有するクラス
//Petit Note (c)さとぴあ @satopian 2021-2026 MIT License
//https://paintbbs.sakura.ne.jp/

$sns_share_inc_ver = 20261222;
class sns_share
{

	//シェアするserverの選択画面
	public static function set_share_server(): void
	{
		global $en, $skindir, $servers, $petit_lot;

		//不正なクエリパラメータの時は 403 Forbiddenを返す
		$allowed_keys = array_fill_keys(['mode', 'encoded_t', 'encoded_u'], true);
		validateQueryParameters($allowed_keys);

		//ShareするServerの一覧
		//｢"ラジオボタンに表示するServer名","snsのserverのurl"｣
		$dat['servers'] = $servers ??
			[
				["X", "https://x.com"],
				["Bluesky", "https://bsky.app"],
				["Threads", "https://www.threads.net"],
				["Pommu", "https://ch.dlsite.com/pommu"],
				["Pawoo", "https://pawoo.net"],
				["fedibird.com", "https://fedibird.com"],
				["misskey.io", "https://misskey.io"],
				["xissmie.xfolio.jp", "https://xissmie.xfolio.jp"],
				["misskey.design", "https://misskey.design"],
				["nijimiss.moe", "https://nijimiss.moe"],
			];
		//設定項目ここまで

		$dat['servers'][] = [($en ? "Direct input" : "直接入力"), "direct"]; //直接入力の箇所はそのまま。

		$dat['encoded_t'] = filter_input_data('GET', "encoded_t");
		$encoded_u = filter_input_data('GET', "encoded_u");
		$dat['encoded_u'] = self::build_share_url($encoded_u);
		$dat['sns_server_radio_cookie'] = (string)filter_input_data('COOKIE', "sns_server_radio_cookie");
		$dat['sns_server_direct_input_cookie'] = (string)filter_input_data('COOKIE', "sns_server_direct_input_cookie");

		$dat['csp_nonce'] = (new CSP_Nonce())->csp_nonce();
		//HTML出力
		htmloutput(SET_SHARE_SERVER, $dat);
	}

	/**
	 * @param string $encoded_u
	 * @return string
	 */
	private static function build_share_url(string $encoded_u): string
	{

		$parse_url = parse_url($encoded_u, PHP_URL_QUERY);
		parse_str($parse_url, $q);
		if (!isset($q['res']) || !ctype_digit($q['res'])) {
			header("HTTP/1.1 403 Forbidden");
			exit();
		}

		return ROOT_URL . PHP_SELF . '?res=' . $q['res'];
	}

	//SNSへ共有リンクを送信
	public static function post_share_server(): void
	{
		global $en;

		check_same_origin();

		$sns_server_radio = (string)filter_input_data('POST', "sns_server_radio", FILTER_VALIDATE_URL);
		$sns_server_radio_for_cookie = (string)filter_input_data('POST', "sns_server_radio"); //directを判定するためurlでバリデーションしていない
		$sns_server_radio_for_cookie = ($sns_server_radio_for_cookie === 'direct') ? 'direct' : $sns_server_radio;
		$sns_server_direct_input = (string)filter_input_data('POST', "sns_server_direct_input", FILTER_VALIDATE_URL);
		$encoded_t = (string)filter_input_data('POST', "encoded_t");
		$encoded_t = rawurlencode($encoded_t);
		$encoded_u = (string)filter_input_data('POST', "encoded_u");
		$encoded_u = self::build_share_url($encoded_u);
		$encoded_u = rawurlencode($encoded_u);
		setcookie("sns_server_radio_cookie", $sns_server_radio_for_cookie, time() + (86400 * 30), "", "", false, true);
		setcookie("sns_server_direct_input_cookie", $sns_server_direct_input, time() + (86400 * 30), "", "", false, true);
		$share_url = '';

		if ($sns_server_radio) {
			if (in_array($sns_server_radio, ["https://x.com", "https://twitter.com"])) {
				$share_url = "https://x.com/intent/tweet?text=";
			} elseif ($sns_server_radio === "https://bsky.app") {
				$share_url = "https://bsky.app/intent/compose?text=";
			} elseif ($sns_server_radio === "https://www.threads.net") {
				$share_url = "https://www.threads.net/intent/post?text=";
			} elseif ($sns_server_radio === "https://ch.dlsite.com/pommu") {
				$pommu_nsfw_falgtext = "r18=0";
				$share_url = "https://ch.dlsite.com/pommu/intent/posts/create?{$pommu_nsfw_falgtext}&text=";
			} else {
				$share_url = $sns_server_radio . "/share?text=";
			}
		} elseif ($sns_server_direct_input) { //直接入力時
			if ($sns_server_direct_input === "https://bsky.app") {
				$share_url = "https://bsky.app/intent/compose?text=";
			} elseif ($sns_server_direct_input === "https://www.threads.net") {
				$share_url = "https://www.threads.net/intent/post?text=";
			} else {
				$share_url = $sns_server_direct_input . "/share?text=";
			}
		}
		$share_url .= $encoded_t . '%20' . $encoded_u;
		$share_url = validated_url($share_url);
		$share_url = (parse_url($share_url, PHP_URL_SCHEME) === "https") ? $share_url : '';

		if (!$share_url) {
			error($en ? "Please select an SNS sharing destination." : "SNSの共有先を選択してください。");
		}
		header('Location:' . $share_url);
	}
}

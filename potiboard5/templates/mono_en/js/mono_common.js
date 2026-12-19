"use strict";
// @ts-check

//ブラウザの優先言語が日本語以外の時は英語で表示
/**
 * @type {string}
 */
// @ts-ignore
const lang = (
  navigator.languages?.[0] ||
  navigator.language ||
  ""
).toLowerCase();
/**
 * @type {boolean}
 */
// @ts-ignore
const en = lang.startsWith("ja") ? false : true;

/**
 * ブラウザ自動化ツールかどうか判定
 * @returns {boolean}
 */
const isAutomaticBrowser = () => {
  const languages_length0 = navigator.languages.length === 0;
  const webdriver = navigator.webdriver;
  if (webdriver || languages_length0) {
    return true;
  }
  return false;
};

/**
 * @description Cookieから値を取得する
 * @param {string} key
 * @returns {string}
 */
const GetCookie = (key) => {
  var tmp = document.cookie + ";";
  var tmp1 = tmp.indexOf(key, 0);
  if (tmp1 != -1) {
    tmp = tmp.substring(tmp1, tmp.length);
    var start = tmp.indexOf("=", 0) + 1;
    var end = tmp.indexOf(";", start);
    return decodeURIComponent(tmp.substring(start, end));
  }
  return "";
};

/**
 * @description CookieからcolorIdxを取得して、対応するCSSを有効化する
 */
const colorIdx = GetCookie("colorIdx") || 0;
const enableCSS = document.getElementById(`css${colorIdx}`);
if (enableCSS instanceof HTMLLinkElement) {
  enableCSS.disabled = false;
}
document.querySelectorAll('link[id^="css"]').forEach((link) => {
  if (link !== enableCSS) {
    if (link instanceof HTMLLinkElement) {
      link.disabled = true;
    }
  }
});

/**
 * @description 選択されたスタイルをCookieに保存する
 * @param {HTMLSelectElement} selectEl
 * @returns {void}
 */
const SetCss = (selectEl) => {
  if (selectEl instanceof HTMLSelectElement) {
    const colorIdx = selectEl.selectedIndex || 0;
    SetCookie("colorIdx", colorIdx.toString());
    const enableCSS = document.getElementById(`css${colorIdx}`);
    if (enableCSS instanceof HTMLLinkElement) {
      enableCSS.disabled = false;
    }
    document.querySelectorAll('link[id^="css"]').forEach((link) => {
      if (link !== enableCSS) {
        if (link instanceof HTMLLinkElement) {
          link.disabled = true;
        }
      }
    });
  }
};

/**
 * @description Cookieに値を保存する
 * @param {string} key
 * @param {string} val
 * @returns {void}
 */
const SetCookie = (key, val) => {
  document.cookie = key + "=" + encodeURIComponent(val) + ";max-age=31536000;";
};

/**
 * @description ページが読み込まれたときに、CookieからcolorIdxを取得して、セレクトメニューの選択状態を更新する
 * @returns {void}
 */
const select_mystyle = document.getElementById("mystyle");
if (select_mystyle instanceof HTMLSelectElement) {
  select_mystyle.selectedIndex = Number(colorIdx);
}

/**
 * セレクトメニューでCSSをセットする
 */
if (select_mystyle instanceof HTMLSelectElement) {
  select_mystyle.addEventListener("change", (e) => {
    const target = e.target;
    if (target instanceof HTMLSelectElement) {
      SetCss(target);
    }
  });
}

/**
 * data-action属性を持つ要素のクリックイベントを処理する
 */
document.addEventListener("click", (e) => {
  const target = e.target;
  const el = target instanceof Element ? target.closest("[data-action]") : null;
  if (!el || !(el instanceof HTMLElement)) {
    return;
  }
  const action = el.dataset.action;
  switch (action) {
    case "historyback":
      //ヒストリーバック
      e.preventDefault();
      history.back();
      break;
    case "close":
      //ウィンドウを閉じる
      e.preventDefault();
      window.close();
      break;
    case "download":
      //ダウンロード
      e.preventDefault();
      const downloadUrl = el.dataset.downloadurl;
      if (downloadUrl) {
        location.href = downloadUrl;
      }
    default:
      break;
  }
});

/**
 * shareするSNSのserver一覧を開く
 */
// @ts-ignore
class petitNoteSNSShare {
  constructor() {
    /**
     * @type {any} this.snsWindow
     */
    this.snsWindow = null; // グローバル変数としてウィンドウオブジェクトを保存する
    this.url = "";
    this.listener();
  }

  /**
   * shareするSNSのserver一覧を開く
   * @param {HTMLElement} target Event.currentTarget
   * @param {number} width
   * @param {number} height
   */
  open_sns_server_window(target, width = 600, height = 600) {
    // 幅と高さが数値であることを確認
    // 幅と高さが正の値であることを確認
    if (isNaN(width) || width < 300 || isNaN(height) || height < 300) {
      width = 600; // デフォルト値
      height = 600; // デフォルト値
    }
    this.url =
      (target instanceof HTMLElement && target.dataset.shareurl) ||
      (target instanceof HTMLAnchorElement ? target.href : "");

    const windowFeatures = "width=" + width + ",height=" + height; // ウィンドウのサイズを指定
    if (this.snsWindow && !this.snsWindow.closed) {
      this.snsWindow.focus(); // 既に開かれているウィンドウがあればフォーカスする
    } else {
      if (!this.url) {
        console.error("Invalid target for SNS server window.");
        return;
      }
      this.snsWindow = window.open(this.url, "_blank", windowFeatures); // 新しいウィンドウを開く

      if (!this.snsWindow) {
        console.error("Failed to open SNS server window.");
        return;
      }
      /**
       * ウィンドウがフォーカスを失った時の処理
       */
      this.snsWindow.addEventListener("blur", () => {
        try {
          const resolvedUrl = new URL(this.url, location.href).href;
          if (this.snsWindow.location.href === resolvedUrl) {
            this.snsWindow.close(); // URLが変更されていない場合はウィンドウを閉じる
          }
        } catch {}
      });
    }
  }
  listener() {
    document.addEventListener("click", (e) => {
      const target =
        e.target instanceof Element
          ? e.target.closest("[data-shareurl]")
          : null;
      if (!(target instanceof HTMLElement)) {
        return;
      }
      e.preventDefault();
      const { width, height } = target.dataset;
      this.open_sns_server_window(target, Number(width), Number(height));
    });
  }
}

document.addEventListener("DOMContentLoaded", () => {
  new petitNoteSNSShare();
});

/**
 * @description ページが表示されたときに、すべてのsubmitボタンを有効化する
 * @returns {void}
 */
window.addEventListener("pageshow", () => {
  // すべてのsubmitボタンを取得
  const submitButtons = document.querySelectorAll('[type="submit"]');

  /**
   * @description すべてのsubmitボタンを有効化する
   * @param {HTMLInputElement} btn
   */
  submitButtons.forEach((btn) => {
    if (btn instanceof HTMLInputElement) {
      // ボタンを有効化
      btn.disabled = false;
    }
  });
});

addEventListener("DOMContentLoaded", () => {
  /**
   * @description URLクエリからresidを取得して指定idへページ内を移動
   */
  const urlParams = new URLSearchParams(window.location.search);
  const resid = urlParams.get("resid");
  const document_resid = resid ? document.getElementById(resid) : null;
  if (document_resid) {
    document_resid.scrollIntoView();
  }

  /**
   * @description JavaScriptによるCookie発行
   */
  const paintform = document.getElementById("paint_form");
  if (paintform instanceof HTMLFormElement) {
    /**
     * @description paint_formのsubmitイベントでCookieを発行、二度押しを防止する
     */
    paintform.onsubmit = () => {
      const picwInput = paintform.elements.namedItem("picw");
      const pichInput = paintform.elements.namedItem("pich");
      const shiInput = paintform.elements.namedItem("shi");

      if (picwInput instanceof HTMLInputElement) {
        SetCookie("picwc", picwInput.value);
      }
      if (pichInput instanceof HTMLInputElement) {
        SetCookie("pichc", pichInput.value);
      }
      if (shiInput instanceof HTMLSelectElement) {
        SetCookie("appletc", shiInput.value);
      }
      // 二度押し防止
      const submitButton = paintform.querySelector('[type="submit"]');
      if (submitButton instanceof HTMLInputElement) {
        submitButton.disabled = true;
      }
    };
  }
  const commentform = document.getElementById("comment_form");
  if (commentform instanceof HTMLFormElement) {
    /**
     * @description comment_formのsubmitイベントでCookieを発行、二度押しを防止する
     */
    commentform.onsubmit = (e) => {
      e.preventDefault(); // フォームのデフォルトの送信を防ぐ

      //自動化ツールによる自動送信を拒否する
      if (isAutomaticBrowser()) {
        alert(en ? "The post has been rejected." : "拒絶されました。");
        return;
      }

      /**
       * @description Cookie発行
       */
      const nameInput = commentform.elements.namedItem("name");
      const urlInput = commentform.elements.namedItem("url");
      const pwdInput = commentform.elements.namedItem("pwd");

      if (nameInput instanceof HTMLInputElement) {
        SetCookie("namec", nameInput.value);
      }
      if (urlInput instanceof HTMLInputElement) {
        SetCookie("urlc", urlInput.value);
      }
      if (pwdInput instanceof HTMLInputElement) {
        SetCookie("pwdc", pwdInput.value);
      }
      // JSからの送信であることを示す hidden フィールドを追加
      const hidden = document.createElement("input");
      hidden.type = "hidden";
      hidden.name = "js_submit_flag";
      hidden.value = "1";
      commentform.appendChild(hidden);

      const submitButton = commentform.querySelector('[type="submit"]');
      if (submitButton instanceof HTMLInputElement) {
        // 二度押し防止
        submitButton.disabled = true;
        // フォームを送信
        submitButton.form?.submit();
      }
    };
  }

  /**
   * JavascriptでPOSTして管理者画面を開く
   */
  document.querySelectorAll(".js_admin_in_link").forEach((js_admin_in_link) => {
    js_admin_in_link.addEventListener("click", (e) => {
      e.preventDefault(); // フォームのデフォルトの送信を防ぐ
      //ブラウザ自動化ツールを拒絶
      if (isAutomaticBrowser()) {
        alert(en ? "The post has been rejected." : "拒絶されました。");
        return;
      }
      if (!(js_admin_in_link instanceof HTMLAnchorElement)) {
        return;
      }
      const url = new URL(js_admin_in_link.href);
      const form = document.createElement("form");
      form.action = url.pathname; // クエリ抜きの $self 相当
      form.method = "POST";

      /**
       * @param  {string} name
       * @param  {string} value
       */
      const append = (name, value) => {
        const i = document.createElement("input");
        i.type = "hidden";
        i.name = name;
        i.value = value || "";
        form.appendChild(i);
      };

      append("mode", "admin_in");

      document.body.appendChild(form);
      form.submit();
      document.body.removeChild(form);
    });
  });

  /**
   * JavascriptでPOST
   */
  document
    .querySelectorAll("[data-submit-link]")
    .forEach((data_submit_link) => {
      data_submit_link.addEventListener("click", (e) => {
        if (isAutomaticBrowser()) {
          alert(en ? "The post has been rejected." : "拒絶されました。");
          return;
        }
        if (!(data_submit_link instanceof HTMLAnchorElement)) {
          return;
        }

        //ブラウザ自動化ツールを拒絶
        e.preventDefault(); // フォームのデフォルトの送信を防ぐ

        if (isAutomaticBrowser()) {
          alert(en ? "The post has been rejected." : "拒絶されました。");
          return;
        }
        const trigger = data_submit_link;
        const url = new URL(trigger.href);
        const form = document.createElement("form");
        form.action = url.pathname; // クエリ抜きの $self 相当
        form.method = "POST";

        /**
         * @param  {string} name
         * @param  {string} value
         */
        const append = (name, value) => {
          const i = document.createElement("input");
          i.type = "hidden";
          i.name = name;
          i.value = value || "";
          form.appendChild(i);
          form.target = trigger.dataset.target ? "_blank" : "_self";
        };

        const mode = trigger.dataset.mode ?? "";
        const resno = trigger.dataset.resno ?? "";
        const no = trigger.dataset.no ?? "";
        const pch = trigger.dataset.pch ?? "";

        append("mode", mode);
        append("resno", resno);
        append("no", no);
        append("pch", pch);

        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
      });
    });

  /**
   * @description スマホの時はPC用のメニューを非表示
   */
  if (navigator.maxTouchPoints && screen.width < 600) {
    const for_mobile = document.getElementById("for_mobile");
    if (for_mobile) {
      for_mobile.textContent = ".for_pc{display: none;}";
    }
  }

  /**
   * 動画保存するアプリと保存しないアプリの時の表示切り替え
   * @param {boolean} usePlayback
   * @returns {void}
   */
  const toggleHideAnimation = (usePlayback) => {
    const save_playback = document.getElementById("save_playback");
    if (save_playback) {
      save_playback.style.display = usePlayback ? "inline-block" : "none";
    }
  };
  const select_app = document.getElementById("select_app");
  /**
   * @description セレクトメニューの変更イベント
   */
  if (select_app instanceof HTMLSelectElement) {
    const usePlaybackApps = ["neo", "tegaki", "1", "2"];

    select_app.addEventListener("change", (e) => {
      if (!(e.target instanceof HTMLSelectElement)) return;
      toggleHideAnimation(usePlaybackApps.includes(e.target.value));
    });

    // 初期値の設定を反映
    toggleHideAnimation(usePlaybackApps.includes(select_app.value));
  }

  document.documentElement.style.visibility = "visible";
});

/**
 * スクロールすると出てくるトップに戻るボタン
 * Petit Note (c)さとぴあ satopian 2021-2026 MIT License
 * https://paintbbs.sakura.ne.jp/
 */
//@ts-ignore
class petitNoteScrollToTop {
  constructor() {
    this.pagetop = document.getElementById("page_top");
    /**@type {number} */
    this.scrollTimeout; // スクロールが停止したタイミングをキャッチするタイマー
    if (!this.pagetop) {
      return; // pagetopが存在しない場合は処理を終了
    }
    // 初期状態で非表示
    const cssOpacity = getComputedStyle(this.pagetop).opacity; // CSSから最大opacity取得
    // CSSで設定されているopacityの値を動的に取得（上限として使用）
    const parseFloatOpacity = parseFloat(cssOpacity);
    this.maxOpacity = parseFloatOpacity;
    this.pagetop.style.visibility = "hidden"; // 初期状態で非表示
    this.pagetop.style.opacity = "0"; // 初期opacityを0に設定
    this.listener();
  }

  /**
   * フェードイン/フェードアウトを管理する関数
   * @param {HTMLElement} el
   * @param {number} to 0でフェードアウト、1でフェードイン
   * @param {number} duration フェードの持続時間（ミリ秒）
   */
  fade(el, to, duration = 500) {
    const startOpacity = parseFloat(el.style.opacity || "0");
    let startTime = performance.now();
    /**@type {FrameRequestCallback} */
    const fadeStep = (now) => {
      const elapsed = now - startTime;
      const progress = Math.min(elapsed / duration, 1);
      let opacity = startOpacity + (to - startOpacity) * progress;

      if (typeof this.maxOpacity === "number") {
        opacity = Math.min(opacity, this.maxOpacity);
      }
      el.style.opacity = opacity.toFixed(2);

      if (progress < 1) {
        requestAnimationFrame(fadeStep);
      } else {
        if (to === 0) {
          el.style.visibility = "hidden"; // 完全にフェードアウトしたら非表示
        }
      }
    };

    if (to === 1) {
      el.style.visibility = "visible"; // フェードインで表示
    }

    requestAnimationFrame(fadeStep);
  }

  /**
   * スムーススクロール
   * @param {number} duration
   */
  smoothScrollToTop(duration = 500) {
    // 0.5秒かけてスクロール
    const start = window.scrollY;
    const startTime = performance.now();
    /**@type {FrameRequestCallback} */
    const scrollStep = (now) => {
      const elapsed = now - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const ease = 1 - Math.pow(1 - progress, 3); // ease-out効果

      window.scrollTo(0, start * (1 - ease));

      if (progress < 1) {
        requestAnimationFrame(scrollStep);
      } else {
        if (this.pagetop) {
          this.fade(this.pagetop, 0, 500); // スクロール完了後にフェードアウト
        }
      }
    };

    requestAnimationFrame(scrollStep);
  }

  listener() {
    /**
     * スクロール時の処理
     */
    window.addEventListener("scroll", () => {
      // スクロール開始後に表示
      if (window.scrollY > 100 && this.pagetop?.style.visibility === "hidden") {
        this.fade(this.pagetop, 1, 500); // 0.5秒でフェードイン
      }

      // スクロール停止後に非表示
      clearTimeout(this.scrollTimeout);
      this.scrollTimeout = setTimeout(() => {
        if (window.scrollY <= 100) {
          if (this.pagetop) {
            this.fade(this.pagetop, 0, 200); // 0.2秒でフェードアウト
          }
        }
      }, 200); // 200msの遅延で非表示
    });

    /**
     * トップに戻るボタンがクリックされたときの処理
     * @param {Event} e
     */
    this.pagetop?.addEventListener("click", (e) => {
      e.preventDefault();
      this.smoothScrollToTop(500); // 0.5秒でスクロール
    });
  }
}

document.addEventListener("DOMContentLoaded", () => {
  new petitNoteScrollToTop();
});

/**
 * 画像ファイルを添付
 * Petit Note (c)さとぴあ satopian 2021-2026 MIT License
 * https://paintbbs.sakura.ne.jp/
 */
//@ts-ignore
class petitNoteImagePreview {
  constructor() {
    this.preview = document.getElementById("attach_preview");
    //添付ファイルを削除するボタン
    this.removeAttachmentBtn = document.getElementById("remove_attachment_btn");
    this.removePchAttachmentBtn = document.getElementById(
      "remove_pch_attachment_btn",
    );
    if (this.removeAttachmentBtn) {
      this.removeAttachmentBtn.style.cursor = "pointer";
    }
    this.fileInput = document.querySelector('#comment_form input[type="file"]');
    this.pchFileInput = document.querySelector(
      '#paint_form input[type="file"]',
    );

    this.setupFilePreviewAndSizeCheck("comment_form");
    this.setupFilePreviewAndSizeCheck("paint_form");

    this.listener();
  }
  /**
   * @description 画像プレビューをクリアする
   * @returns {void}
   */
  clear_css_preview() {
    const preview = this.preview;
    if (preview instanceof HTMLImageElement) {
      preview.src = ""; // メモリ上の画像を表示
      preview.style.marginTop = "";
      preview.style.marginBottom = "";
      preview.style.height = ""; //高さのリセット
      preview.style.display = "none"; //非表示
    }
    //選択解除リンクを非表示
    if (this.removeAttachmentBtn) {
      this.removeAttachmentBtn.style.display = "none";
    }
    if (this.fileInput instanceof HTMLInputElement) {
      this.fileInput.value = "";
      this.fileInput.style.width = "";
    }
  }
  /**
   * ファイルサイズチェック
   * @param {string} formId
   * @returns {void}
   */
  setupFilePreviewAndSizeCheck(formId) {
    const form = document.getElementById(formId);
    if (!(form instanceof HTMLFormElement)) return;

    const maxInput = form.querySelector('input[name="MAX_FILE_SIZE"]');
    if (!(maxInput instanceof HTMLInputElement)) return;

    const maxSize = parseInt(maxInput.value, 10);

    form.addEventListener("change", (e) => {
      const target = e.target;

      if (
        target instanceof HTMLInputElement &&
        target.type === "file" &&
        target.files &&
        target.files.length > 0
      ) {
        const file = target.files?.[0];
        if (file && file.size > maxSize) {
          alert(
            en ? "The file is too large." : "ファイルサイズが大きすぎます。",
          );
          target.value = ""; // 入力をクリア
          this.clear_css_preview();
          return;
        }
        // paint_formの時は画像プレビュー表示しない
        if (formId === "paint_form") {
          //ペイントフォームの選択解除ボタンを表示
          if (this.removePchAttachmentBtn) {
            this.removePchAttachmentBtn.style.display = "inline-block";
            if (this.pchFileInput instanceof HTMLInputElement) {
              this.pchFileInput.style.width = "inherit";
            }
          }
          return;
        }
        //選択解除ボタンを表示
        if (this.removeAttachmentBtn) {
          this.removeAttachmentBtn.style.display = "inline-block";
        }
        if (this.fileInput instanceof HTMLInputElement) {
          this.fileInput.style.width = "inherit";
        }
        //画像プレビュー表示
        const reader = new FileReader();
        const preview = this.preview;
        reader.onload = (e) => {
          if (reader && preview instanceof HTMLImageElement) {
            const result = e.target && e.target.result;
            if (typeof result === "string") {
              const testImg = new Image();
              testImg.onload = () => {
                preview.src = result; // メモリ上の画像を表示
                preview.style.marginTop = "15px";
                preview.style.marginBottom = "8px";
                preview.style.height = "fit-content"; //高さ自動調整
                preview.style.display = "block"; //表示
              };
              testImg.onerror = () => {
                this.clear_css_preview();
                alert(
                  en
                    ? "This file is an unsupported format."
                    : "対応していないファイル形式です。",
                );
                return;
              };
              testImg.src = result;
            }
          }
        };
        if (file instanceof Blob) {
          reader.readAsDataURL(file);
        }
      }
    });
  }
  listener() {
    this.removeAttachmentBtn?.addEventListener("click", (e) => {
      e.preventDefault();
      this.clear_css_preview();
    });
    this.removePchAttachmentBtn?.addEventListener("click", (e) => {
      e.preventDefault();
      //選択解除リンクを非表示
      if (this.removePchAttachmentBtn) {
        this.removePchAttachmentBtn.style.display = "none";
      }
      if (this.pchFileInput instanceof HTMLInputElement) {
        this.pchFileInput.value = "";
        this.pchFileInput.style.width = "";
      }
    });

    /**
     * @description ページが表示されたときに、comment_formとpaint_formのファイル入力をクリアする
     * @returns {void}
     */
    window.addEventListener("pageshow", () => {
      const formIds = ["comment_form", "paint_form"];
      formIds.forEach((id) => {
        const form = document.getElementById(id);
        if (form instanceof HTMLFormElement) {
          const fileInputs = form.querySelectorAll('input[type="file"]');
          fileInputs.forEach((input) => {
            if (input instanceof HTMLInputElement) {
              input.value = "";
            }
          });
        }
      });
    });

    //クリップボードから画像をペースト
    const textarea = document.querySelector("#comment_form textarea");
    textarea?.addEventListener("paste", (e) => {
      const fileInput = this.fileInput;
      if (!(fileInput instanceof HTMLInputElement)) {
        return;
      }
      /** @type {ClipboardEvent} */
      if (!(e instanceof ClipboardEvent)) {
        return;
      }

      const items = e.clipboardData?.items;
      if (!items || items.length === 0) return;

      const item = Array.from(items).find(
        (i) => i.kind === "file" && i.type.indexOf("image") !== -1,
      );
      if (!item) return;

      const file = item.getAsFile();
      if (!file) return;

      const dt = new DataTransfer();
      dt.items.add(file);
      fileInput.files = dt.files;

      fileInput.dispatchEvent(new Event("change", { bubbles: true }));
      e.preventDefault();
    });
  }
}
document.addEventListener("DOMContentLoaded", () => {
  new petitNoteImagePreview();
});
// @ts-ignore
jQuery(function () {
  //Lightbox
  // @ts-ignore
  if (typeof lightbox !== "undefined") {
    // @ts-ignore
    lightbox.option({
      alwaysShowNavOnTouchDevices: true,
      disableScrolling: true,
      fadeDuration: 0,
      resizeDuration: 500,
      imageFadeDuration: 500,
      wrapAround: true,
    });
  }
});

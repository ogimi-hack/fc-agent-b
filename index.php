<?php get_header();?>
      
      <!-- ------------------------------------
        MV
        ------------------------------------- -->
        <div class="mv">
            <div class="mv-bg">
                <div class="mv__inner">
                    <div class="mv-text-area"> <!--flex-contents-->
                        <div class="mv-text-area__top--sp">
                            <div class="mv-text-area__top">
                                <p class="mv-text-area__top--text01 red"><span class="bg-white">本気な企業も</span><span class="white">、</span><span class="bg-white">そうでない企業も</span></p>
                                <p class="mv-text-area__top--text02">フランチャイズな事業投資の一つの形</p>
                            </div>
                            <div class="mv-text-area__logo">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/mv-logo.png" alt="">
                            </div>
                        </div>
                        <div class="mv-text-area__bottom--sp">
                            <h2 class="mv-text-are__logo-text white">
                                フランチャイズでの事業拡大は<br>プロと伴走する時代へ
                            </h2>
                            <p class="mv-text-area__bottom white">
                                ［資金の相談から、開業までサポート］<br>［本部のリアルな情報を提供］<br>［事業拡大計画にそった本部様をご紹介］
                            </p>
                        </div>
                    </div>
                    <div class="mv__img-area">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/mv-main-img-pc02.png" alt="mvガッツポーズの男性">
                        <div class="mv__img-area--icon-sp red sp-only">
                            <p class="mv__img-area--icon-sp-text">FC本部<br><span class="mv__img-area--icon-sp-text-flex"><span class="mv__img-area--icon-sp-num">400</span><span class="mv__img-area--icon-sp-text-m">社</span><span class="mv__img-area--icon-sp-text-rl">以上</span></span><br>紹介可能</p>
                        </div>
                    </div>
                </div>
                <div class="mv__bottom">
                    <div class="mv__bottom--item mv__bottom--item-column">
                        <p class="mv__bottom--item-text red"><span class="mv__bottom--item-text-s">ご紹介可能なFC本部様</span><br class="tb-only"><span class="mv__bottom--item-text-num">400</span><span class="mv__bottom--item-text-s mv__bottom--item-text-s-2">社以上</span></p>
                    </div>
                    <div class="mv__bottom--item">
                        <p class="mv__bottom--item-text red"><span class="mv__bottom--item-text-l">複数店舗展開</span><span class="mv__bottom--item-text-s">で安心本部多数</span></p>
                    </div>
                    <div class="mv__bottom--item">
                        <p class="mv__bottom--item-text red"><span class="mv__bottom--item-text-l">手放し運用で</span><span class="mv__bottom--item-text-s">高収入本部多数</span></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ------------------------------------
        コンタクト-01
        ------------------------------------- -->
        <section class="contact section-01">
            <div class="contact__wrap">
                <div class="contact__title">
                    <p class="contact__title--top">専門のアドバイザーが<br class="pc-only">ご返信いたします。</p>
                    <h2 class="contact__title--main">まずは<span class="red">無料登録</span>で<br class="sp-only">LINE・オンライン相談</h2>
                    <p class="contact__title--bottom">1分で登録完了</p>
                </div>

                <!-- --------------- フォーム --------------- -->
                <div class="contact__form--wrap">
                    <?php echo do_shortcode('[contact-form-7 id="39a35f8" title="コンタクトフォーム 1"]'); ?>
                </div>
            </div>
        </section>

        <!-- ------------------------------------
        toC遷移バナー
        ------------------------------------- -->
		<div class="to-c__wrap">
			<a href="https://fc-agent.jp/" class="to-c-pc show--pc">
				<img src="<?php bloginfo('template_directory'); ?>/img/toc-banner.png" alt="">
			</a>
			<a href="https://fc-agent.jp/" class="to-c-sp show--sp">
				<img src="<?php bloginfo('template_directory'); ?>/img/toc-banner-sp.png" alt="">
			</a>
		</div>

        <!-- ------------------------------------
        商談〜開業まで伴走サポート
        ------------------------------------- -->
        <section class="support section-02">

            <div class="bg-container">
                <div class="bg-grid">
                    <span class="bg-line-left"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                </div>
            </div>

            <div class="support-inner">
                <div class="support__top">
                    <div class="support__top-icon">
                        <p class="support__top-icon--text">もちろん<br class="pc-only"><span class="yellow support__top-icon--text-02">全て<br class="pc-only">無料</span></p>
                    </div>
                    <h2 class="support__top--title">
                        <span class="support__top--title-s">プロとの面談で迷いや悩みを解決</span><br>
                        商談〜開業まで<br class="sp-only"><span class="dot-wrap red"><span class="dot">伴</span><span class="dot">走</span><span class="dot">サ</span><span class="dot">ポ</span><span class="dot">ー</span><span class="dot">ト</span></span>
                    </h2>
                    <p class="support__lead">「FC Agent」は、フランチャイズ業界を知り尽くしたプロのアドバイザーが<br class="pc-only">貴社のご希望条件にマッチしたフランチャイズをご紹介するサービスです。</p>
                </div>
                <div class="support__contents--wrap">
                    <!---->
                    <article class="support__contents--item">
                        <p class="support__contents--item-num">01</p>
                        <div class="support__contents--item-img">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/support-01.png" alt="ヒアリングしている男性">
                        </div>
                        <div class="support__contents--item-text-area">
                            <h3 class="support__contents--item-title">
                                ご登録後は<br>ご要望をヒアリング
                            </h3>
                            <p class="support__contents--item-text">オンライン面談にてご希望の条件をお伺いいたします。実際のFC本部の情報を見ながらご相談が可能です。</p>
                        </div>
                    </article>
                    <!---->
                    <article class="support__contents--item">
                        <p class="support__contents--item-num">02</p>
                        <div class="support__contents--item-img">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/support-02.png" alt="複数のFC本部をご紹介">
                        </div>
                        <div class="support__contents--item-text-area">
                            <h3 class="support__contents--item-title">
                                アドバイザーが選んだ<br>複数のFC本部をご紹介
                            </h3>
                            <p class="support__contents--item-text">FC Agentでは400社以上の本部をご紹介可能です。どんな条件でも最適な本部をご紹介いたします。</p>
                        </div>
                    </article>
                    <!---->
                    <article class="support__contents--item">
                        <p class="support__contents--item-num">03</p>
                        <div class="support__contents--item-img">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/support-03.png" alt="FC本部と商談">
                        </div>
                        <div class="support__contents--item-text-area">
                            <h3 class="support__contents--item-title">
                                FC本部と商談<br>商談後もしっかりサポート
                            </h3>
                            <p class="support__contents--item-text">オンライン面談にてご希望の条件をお伺いいたします。実際のFC本部の情報を見ながらご相談が可能です。</p>
                        </div>
                    </article>
                </div>
                <div class="triangle">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/triangle.png" alt="">
                </div>
                <div class="support__bottom">
                    <p class="support__bottom--text">
                        <span class="support__bottom--text-yellow">何度でも無料</span><span class="support__bottom--text-margin">の</span><span class="support__bottom--text-yellow">徹底サポート</span>で<br>貴社に合った<span class="red support__bottom--text-l">本当<span class="red support__bottom--text-m">に</span>成功</span>できる<br class="sp-only"><span class="red support__bottom--text-l">FC本部<span class="red support__bottom--text-m">と</span>出会<span class="red support__bottom--text-m">える</span><span class="exclamation-mark">！！</span></span>
                    </p>
                </div>
            </div>
        </section>

        <!-- ------------------------------------
        なぜフランチャイズなのか
        ------------------------------------- -->
        <section class="benefits section-03">

            <div class="bg-container">
                <div class="bg-grid">
                    <span class="bg-line-left-2"></span>
                    <span class="bg-line-2"></span>
                    <span class="bg-line-2"></span>
                    <span class="bg-line-2"></span>
                    <span class="bg-line-2"></span>
                </div>
            </div>

            <div class="benefits__wrap">
                <div class="benefits__inner">
                    <div class="benefits__text-area">
                        <div class="title__wrap benefits__title">
                            <div class="title__en">
                                <div class="title__en--circle"></div>
                                <p class="title__en--text red">Benefits</p>
                            </div>
                            <div class="title__ja">
                                <p class="title__ja--top benefits-title__ja--top">株式投資、不動産投資、社内新規事業…色々あるけど</p>
                                <h2 class="title__ja--bottom">なぜ<span class="red">フランチャイズ</span>なのか？</h2>
                            </div>
                        </div>
                        <p class="benefits__text-area--bottom">フランチャイズはリスクが少なく、かつ店舗拡大などにより一気に事業をスケールさせることが可能です。<br>既存事業とのシナジーにより、FC単体だけの収益だけでなく既存事業の成長にも繋がります。既存事業のノウハウやリソースを活かしたFC加盟であれば、成長率も高く早期の投資回収と収益化が可能です。
                        </p>
                    </div>
                    <figure class="benefits__merit--figure">
                        <picture class="benefits__merit--picture">
                            <img class="benefits__merit--img" src="<?php echo get_template_directory_uri(); ?>/img/benefits-merit-img.png" alt="法人がFC加盟するメリット">
                        </picture>
                    </figure>
                </div>
                <!-- スライダー -->
                <div class="slider">
                    <div class="slider-item">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/benefits-bg-text.svg" alt="">
                    </div>
                    <div class="slider-item">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/benefits-bg-text.svg" alt="">
                    </div>
                </div>
            </div>
            <div class="benefits__bottom">
                <div class="benefits__bottom--inner">
                    <figure class="benefits__bottom--img-figure">
                        <img class="benefits__bottom--img" src="<?php echo get_template_directory_uri(); ?>/img/benefits-img.png" alt="スーツ姿の女性と男性">
                    </figure>
                    <div class="benefits__bottom--text-area">
                        <h3 class="benefits__bottom--title">
                            <span class="benefits__bottom--title-1">多くの企業がFC加盟で</span><br>
                            <span class="benefits__bottom--title-2">事業を拡大しています</span>
                        </h3>
                        <p class="benefits__bottom--text">近年、企業によるフランチャイズ加盟は増加傾向にあり、1万社以上がFC加盟していると言われています。FC Agentでもたった1ヶ月で<span class="benefits__bottom--text-red">100社以上からご相談</span>を受けています！</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ------------------------------------
        適切なご提案が可能
        ------------------------------------- -->
        <section class="suggestion section-02">

            <div class="bg-container">
                <div class="bg-grid">
                    <span class="bg-line-left"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                </div>
            </div>

            <div class="suggestion__inner">
                <div class="title__wrap suggestion__title">
                    <div class="title__en">
                        <div class="title__en--circle"></div>
                        <p class="title__en--text red">Suggestion</p>
                    </div>
                    <div class="title__ja">
                        <p class="title__ja--top">法人様のお悩みニーズに対して</p>
                        <h2 class="title__ja--bottom title__ja--under-line"><span class="red">適切なご提案</span>が可能</h2>
                    </div>
                </div>
                <div class="suggestion__contents--wrap">
                    <!-- 01 -->
                    <div class="suggestion__contents">
                        <div class="suggestion__contents--left red">
                            <p class="suggestion__contents--left-text">Needs</p>
                            <p class="suggestion__contents--left-num">01</p>
                        </div>
                        <div class="suggestion__contents--right">
                            <h3 class="suggestion__contents--title bg-white"><span class="suggestion__contents--title-1">事業の<span class="suggestion__contents--title-red">新しい柱</span>を作りたい</span></h3>
                            <p class="suggestion__contents--text">貴社の事業に相乗効果のあるものや<br class="pc-only">ノウハウを生かせるものという視点からも提案いたします！</p>
                        </div>
                    </div>
                    <!-- 02 -->
                    <div class="suggestion__contents">
                        <div class="suggestion__contents--left red">
                            <p class="suggestion__contents--left-text">Needs</p>
                            <p class="suggestion__contents--left-num">02</p>
                        </div>
                        <div class="suggestion__contents--right">
                            <h3 class="suggestion__contents--title bg-white"><span class="suggestion__contents--title-1">先行きが不安だから</span><br class="sp-only"><span class="suggestion__contents--title-2"><span class="suggestion__contents--title-red">安定した事業</span>をやりたい</span></h3>
                            <p class="suggestion__contents--text">・業界特性や展望性も含めてお話しいたします！<br>・新たにストック性のビジネスを始めたい方におすすなFC本部をご紹介いたします！<br>・「成長市場」「参入障壁が低い」「投資回収期間が短い」などの細かな要望にも対応いたします！</p>
                        </div>
                    </div>
                    <!-- 03 -->
                    <div class="suggestion__contents">
                        <div class="suggestion__contents--left red">
                            <p class="suggestion__contents--left-text">Needs</p>
                            <p class="suggestion__contents--left-num">03</p>
                        </div>
                        <div class="suggestion__contents--right">
                            <h3 class="suggestion__contents--title bg-white"><span class="suggestion__contents--title-1"><span class="suggestion__contents--title-red">利益圧縮</span>のために</span><br class="sp-only"><span class="suggestion__contents--title-2">良いFCはないか</span></h3>
                            <p class="suggestion__contents--text">税務対策を考えている法人様も多くいらっしゃいますので、<br class="pc-only">そういったご提案もさせていただきます！</p>
                        </div>
                    </div>
                    <!-- 04 -->
                    <div class="suggestion__contents">
                        <div class="suggestion__contents--left red">
                            <p class="suggestion__contents--left-text">Needs</p>
                            <p class="suggestion__contents--left-num">04</p>
                        </div>
                        <div class="suggestion__contents--right">
                            <h3 class="suggestion__contents--title bg-white"><span class="suggestion__contents--title-2"><span class="suggestion__contents--title-red">余剰資産</span>や<span class="suggestion__contents--title-red">人材の活用</span>をしたい</span></h3>
                            <p class="suggestion__contents--text">空きスペースの活用や閑散期を補う事業という視点から<br class="pc-only">おすすめなFC本部をご紹介いたします！</p>
                        </div>
                    </div>
                    <!-- 05 -->
                    <div class="suggestion__contents suggestion__contents-mb0">
                        <div class="suggestion__contents--left red">
                            <p class="suggestion__contents--left-text">Needs</p>
                            <p class="suggestion__contents--left-num">05</p>
                        </div>
                        <div class="suggestion__contents--right">
                            <h3 class="suggestion__contents--title bg-white"><span class="suggestion__contents--title-1">新規事業をやりたいが</span><br class="sp-only"><span class="suggestion__contents--title-2"><span class="suggestion__contents--title-red">忙しくて着手できていない</span></span></h3>
                            <p class="suggestion__contents--text">貴社専属のアドバイザーがだんな事業をやりたいのかをしっかりヒアリングし、<br class="pc-only">ご納得のいくまで様々なフランチャイズをご紹介します！</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ------------------------------------
        FC Agentの主なサービス紹介
        ------------------------------------- -->
        <section class="service section-02">

            <div class="bg-container">
                <div class="bg-grid">
                    <span class="bg-line-left-2"></span>
                    <span class="bg-line-2"></span>
                    <span class="bg-line-2"></span>
                    <span class="bg-line-2"></span>
                    <span class="bg-line-2"></span>
                </div>
            </div>

            <div class="service__inner">
                <div class="service__top-img-area">
                    <img class="service__top-img" src="<?php echo get_template_directory_uri(); ?>/img/service-img.png" alt="男性">
                </div>
                <div class="service__inner-bg">

                    <div class="title__wrap service__title">
                        <div class="title__en">
                            <div class="title__en--circle"></div>
                            <p class="title__en--text red">Service</p>
                        </div>
                        <div class="title__ja">
                            <h2 class="title__ja--bottom">FC Agentの<br class="sp-only"><span class="red">主なサービス</span>紹介</h2>
                        </div>
                    </div>
                </div>

                <div class="service__contents--wrap">
                    <!-- 01 -->
                    <article class="service__contents--item">
                        <div class="service__contents--item-title">
                            <figure class="service__contents--icon">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/service-ico-01.png" alt="">
                            </figure>
                            <div class="service__contents--item-title-wrap">
                                <p class="service__contents--item-title-en">Service 01</p>
                                <h3 class="service__contents--item-title-ja">面談やヒアリングにて<br>最適な条件の洗い出し</h3>
                            </div>
                        </div>
                        <div class="service__contents--item-line"></div>
                        <div class="service__contents--item-text-area">
                            <p class="service__contents--item-text">「こんな FCないかな？」と<mark class="service__contents--item-text-accent">おおまかに思い描いている理想</mark>を、プロのアドバイザーとの面談で<mark class="service__contents--item-text-accent">明確な条件へと落とし込み</mark>ます。条件を明確にすることで、<mark class="service__contents--item-text-accent">無駄な面談を無くし、失敗のリスクを抑える</mark>ことができます。</p>
                        </div>
                    </article>
                    <!-- 02 -->
                    <article class="service__contents--item">
                        <div class="service__contents--item-title">
                            <figure class="service__contents--icon">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/service-ico-02.png" alt="">
                            </figure>
                            <div class="service__contents--item-title-wrap">
                                <p class="service__contents--item-title-en">Service 02</p>
                                <h3 class="service__contents--item-title-ja">条件にあったFC本部を<br>納得いくまで無料紹介</h3>
                            </div>
                        </div>
                        <div class="service__contents--item-line"></div>
                        <div class="service__contents--item-text-area">
                            <p class="service__contents--item-text">FC Agentでは<mark class="service__contents--item-text-accent">400社以上のFC本部</mark>をご紹介可能です。FC比較<mark class="service__contents--item-text-accent">メディアに掲載していないFC本部</mark>や<mark class="service__contents--item-text-accent">紹介でしか加盟できないFC本部</mark>などもご紹介可能！<mark class="service__contents--item-text-accent">何社でもご紹介いたします。</mark></p>
                        </div>
                    </article>
                    <!-- 03 -->
                    <article class="service__contents--item">
                        <div class="service__contents--item-title">
                            <figure class="service__contents--icon">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/service-ico-03.png" alt="">
                            </figure>
                            <div class="service__contents--item-title-wrap">
                                <p class="service__contents--item-title-en">Service 03</p>
                                <h3 class="service__contents--item-title-ja">気になるFC本部の<br>詳細なリアル情報をご提供</h3>
                            </div>
                        </div>
                        <div class="service__contents--item-line"></div>
                        <div class="service__contents--item-text-area">
                            <p class="service__contents--item-text"><mark class="service__contents--item-text-accent">資料請求だけでは分からない</mark>細かな<mark class="service__contents--item-text-accent">リアル情報をお伝え</mark>します。FC本部との<mark class="service__contents--item-text-accent">商談に備えた質問の準備</mark>や押さえるべき<mark class="service__contents--item-text-accent">ポイントなどもお伝え</mark>します。</p>
                        </div>
                    </article>
                    <!-- 04 -->
                    <article class="service__contents--item">
                        <div class="service__contents--item-title">
                            <figure class="service__contents--icon">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/service-ico-04.png" alt="">
                            </figure>
                            <div class="service__contents--item-title-wrap">
                                <p class="service__contents--item-title-en">Service 04</p>
                                <h3 class="service__contents--item-title-ja">商談予約からキャンセル、<br>本部との商談同席も可能</h3>
                            </div>
                        </div>
                        <div class="service__contents--item-line"></div>
                        <div class="service__contents--item-text-area">
                            <p class="service__contents--item-text">面倒な商談予約や日程調整、キャンセルからお断りまで<mark class="service__contents--item-text-accent">全て代行</mark>いたします！<mark class="service__contents--item-text-accent">商談同席も可能</mark>ですので、検討者様が<mark class="service__contents--item-text-accent">気にされている点</mark>や<mark class="service__contents--item-text-accent">聞きにくいことも全部聞くことが可能</mark>です！また、<mark class="service__contents--item-text-accent">無理な営業やクロージングをされることもありません。</mark></p>
                        </div>
                    </article>
                    <!-- 05 -->
                    <article class="service__contents--item service__contents--item-mb0">
                        <div class="service__contents--item-title">
                            <figure class="service__contents--icon">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/service-ico-05.png" alt="">
                            </figure>
                            <div class="service__contents--item-title-wrap">
                                <p class="service__contents--item-title-en">Service 05</p>
                                <h3 class="service__contents--item-title-ja">商談後の疑問や不安を<br>解決し、成約までサポート</h3>
                            </div>
                        </div>
                        <div class="service__contents--item-line"></div>
                        <div class="service__contents--item-text-area">
                            <p class="service__contents--item-text">「商談はよかったけど決めかねる」「気に入ったけど<mark class="service__contents--item-text-accent">加盟金準備が不安</mark>」「商談後に<mark class="service__contents--item-text-accent">気になる本部が増えた</mark>」など、<mark class="service__contents--item-text-accent">商談後のサポートも万全！何度でもご相談</mark>いただけます！</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ------------------------------------
        FC本部決定で気をつけたい5つのこと
        ------------------------------------- -->
        <section class="important section-02">

            <div class="bg-container">
                <div class="bg-grid">
                    <span class="bg-line-left"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                </div>
            </div>

            <div class="important__inner">
                <div class="title__wrap important__title">
                    <div class="title__en">
                        <div class="title__en--circle"></div>
                        <p class="title__en--text red">Important points</p>
                    </div>
                    <div class="title__ja">
                        <p class="title__ja--top">こんな決め方はNG！</p>
                        <h2 class="title__ja--bottom">FC本部決定で<br class="sp-only"><span class="red">気をつけたい5つのこと</span></h2>
                    </div>
                </div>

                <div class="important__contents--wrap">
                    <!---->
                    <details class="important__contents--item">
                        <summary class="important__contents--title">
                            <div class="important__contents--title-check">
                                <img class="important__contents--title-check-img" src="<?php echo get_template_directory_uri(); ?>/img/important-check.png" alt="">
                            </div>
                            ３社以上は面談を実施
                        </summary>
                        <p class="important__contents--text">好印象な本部だったとしても３社以上の面談は必須です。良い噂ばかりの本部様でも失敗することはありますし、悪い噂ばかりの本部でも大成功する可能性はあります。業態やサービス内容はもちろんですが、加盟検討者様との相性がとても重要ですので比較検討は慎重に行いましょう。</p>
                    </details>
                    <!---->
                    <details class="important__contents--item">
                        <summary class="important__contents--title">
                            <div class="important__contents--title-check">
                                <img class="important__contents--title-check-img" src="<?php echo get_template_directory_uri(); ?>/img/important-check.png" alt="">
                            </div>
                            流行りだけで選ばない
                        </summary>
                        <p class="important__contents--text">流行りの業界・業態は確かに瞬発的な売上は出せますが、流行が落ち着く時に売り上げが下がるのは加盟店だけではありません。本部も同様に経営が悪化する可能性もあり、その結果サポートが行き届かなくなったりブランド自体の継続が困難になることもあります。流行だけでフランチャイズを選ばず、本当にあなた自身がやりたいことなのか、流行の背景にはなにがあるのか、今後その業界・業態はどうなっていくのかを見極めたうえで加盟しましょう。</p>
                    </details>
                    <!---->
                    <details class="important__contents--item">
                        <summary class="important__contents--title">
                            <div class="important__contents--title-check">
                                <img class="important__contents--title-check-img" src="<?php echo get_template_directory_uri(); ?>/img/important-check.png" alt="">
                            </div>
                            納得いくまで何度も面談を
                        </summary>
                        <p class="important__contents--text">本部との面談時に「良さそう」と思うことは多々あると思います。ただ、その感覚だけで加盟を決めてしまうのは非常に危険です。よいところだけではなく、リスクの部分もしっかり考えましょう。そのリスクをどうリカバリーするか、成功している加盟店はどのように運営しているか、SV（スーパーバイザー）の方はどのような方なのかなど、不安材料を可能な限りつぶすように本部とは何度も面談して加盟を決めましょう。</p>
                    </details>
                    <!---->
                    <details class="important__contents--item">
                        <summary class="important__contents--title">
                            <div class="important__contents--title-check">
                                <img class="important__contents--title-check-img" src="<?php echo get_template_directory_uri(); ?>/img/important-check.png" alt="">
                            </div>
                            プロの意見を参考に
                        </summary>
                        <p class="important__contents--text">フランチャイズを良く知っているプロに相談しましょう。本部との面談ではよい側面は見えても悪い側面はなかなか見えないものです。検討しているフランチャイズがある場合、同じ業界のフランチャイズとの違いや業界特性などの情報や、隠れたリスクなどを、いくつものフランチャイズを知っているプロに聞きましょう。</p>
                    </details>
                    <!---->
                    <details class="important__contents--item important__contents--item-2">
                        <summary class="important__contents--title important__contents--title-pb0">
                            <div class="important__contents--title-check">
                                <img class="important__contents--title-check-img" src="<?php echo get_template_directory_uri(); ?>/img/important-check.png" alt="">
                            </div>
                            売上だけでなく継続も意識
                        </summary>
                        <p class="important__contents--text-2">フランチャイズには契約期間というものがあります。業績が良くないからと言ってすぐにやめれるものではありません。契約期間内の解約は違約金がとられることもあります。収支はもちろん大切ですが、長く続けられるビジネスなのかという視点も持ちましょう。市場的な観点や業務量、人材採用の観点など様々な側面から検討することをおすすめします。</p>
                    </details>
                </div>
            </div>
        </section>

        <!-- ------------------------------------
        FC Agent 3つの強み
        ------------------------------------- -->
        <section class="strength section-02">

            <div class="bg-container">
                <div class="bg-grid">
                    <span class="bg-line-left"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                </div>
            </div>

            <div class="strength__inner">
                <div class="title__wrap strength__title">
                    <div class="title__en">
                        <div class="title__en--circle"></div>
                        <p class="title__en--text red">Strength</p>
                    </div>
                    <div class="title__ja">
                        <p class="title__ja--top">お忙しい方や失敗したくない方に最適!!</p>
                        <h2 class="title__ja--bottom">FC Agent <span class="red">3つの強み</span></h2>
                    </div>
                </div>
                <div class="strength__contents--wrap">
                    <!--01-->
                    <article class="strength__content">
                        <div class="strength__content--top">
                            <div class="strength__content--title-wrap">
                                <p class="strength__content--num">01</p>
                                <h3 class="strength__content--title"><span class="strength__content--title-accent">徹底したFCの専門家が</span><br><span class="strength__content--title-accent">最善のご提案をお約束</span></h3>
                            </div>
                            <div class="strength__content--text-area">
                                <p class="strength__content--text">FC加盟は本部の良し悪しも大切ですが、最も重要なのは加盟者様との相性です！求めている売上や、使える時間、成し得たい未来などを踏まえて選ばないと、どんなに条件のいい本部でも失敗してしまう可能性があります。事業の行末を左右するかもしれないFC加盟。メディアや資料だけでなく、専門家に相談することをお勧めいたします。</p>
                            </div>
                        </div>
                        <div class="strength__content--bottom">
                            <div class="strength__content--bottom-text-area">
                                <div class="strength__content--bottom-text-area-top">
                                    <p class="strength__content--bottom-top">ご要望は当然、<br class="sp-only">人柄や将来設計なども考慮</p>
                                    <h4 class="strength__content--bottom-title">最適なFC本部決定まで<br>専門家がサポート</h4>
                                </div>
                                <div class="strength__content--bottom-text-area-bottom">
                                    <p class="strength__content--bottom-bg-text">業界10年以上のアドバイザー在籍</p>
                                    <p class="strength__content--bottom-text-b">元FCメディア責任者や、税理士法人出身者など事業とお金に特化したアドバイザーが承ります。</p>
                                </div>
                            </div>
                            <figure class="strength__content--bottom-figure">
                                <picture class="strength__content--bottom-picture">
                                    <img class="strength__content--bottom-img" src="<?php echo get_template_directory_uri(); ?>/img/strengh-01.png" alt="提案する様子">
                                </picture>
                            </figure>
                        </div>
                    </article>
                    <!--02-->
                    <article class="strength__content">
                        <div class="strength__content--top">
                            <div class="strength__content--title-wrap">
                                <p class="strength__content--num">02</p>
                                <h3 class="strength__content--title"><span class="strength__content--title-accent">忙しい方でも安心</span><br><span class="strength__content--title-accent">いつでもオンライン<br class="sp-only"><span class="strength__content--title-accent-sp">相談可能</span></span></h3>
                            </div>
                            <div class="strength__content--text-area">
                                <p class="strength__content--text">もう一つとても重要なのが、最善のFC本部探しにはとても時間がかかります。情報収集から始まり、資料請求から面談までで数ヶ月はかかってしまいます。これをなん度も繰り返し、やっと加盟本部が決まるまで最低でも3ヶ月から半年は時間がかかってしまいます。</p>
                            </div>
                        </div>
                        <div class="strength__content--bottom">
                            <div class="strength__content--bottom-text-area">
                                <div class="strength__content--bottom-text-area-top">
                                    <p class="strength__content--bottom-top">すぐに決めていただかなくても大丈夫</p>
                                    <h4 class="strength__content--bottom-title">条件に合ったFC探し<br>全てお任せください<span class="strength__exclamation-mark">！！</span></h4>
                                </div>
                               <div class="strength__content--bottom-text-area-bottom">
                                    <p class="strength__content--bottom-bg-text">LINEやお電話、オンラインでの相談</p>
                                    <p class="strength__content--bottom-text-b">加盟検討者様に代わってアドバイザーが徹底リサーチしたFC本部を紹介。週20社以上の本部紹介も可能！</p>
                                </div>
                            </div>
                            <figure class="strength__content--bottom-figure">
                                <picture class="strength__content--bottom-picture">
                                    <img class="strength__content--bottom-img" src="<?php echo get_template_directory_uri(); ?>/img/strengh-02.png" alt="提案する様子">
                                </picture>
                            </figure>
                        </div>
                    </article>
                    <!--03-->
                    <article class="strength__content strength__content--mb0">
                        <div class="strength__content--top">
                            <div class="strength__content--title-wrap">
                                <p class="strength__content--num">03</p>
                                <h3 class="strength__content--title"><span class="strength__content--title-accent">費用や予算、売上など</span><br><span class="strength__content--title-accent">本部のリアルをお伝え！</span></h3>
                            </div>
                            <div class="strength__content--text-area">
                                <p class="strength__content--text">どんなにいいFC本部が見つかっても費用や予算の調整が合わない場合があります。準備できたとしても本当に売り上がるか、FC本部のサポートが予定通りに行われるかなど不安な要素はなくなりません。</p>
                            </div>
                        </div>
                        <div class="strength__content--bottom">
                            <div class="strength__content--bottom-text-area">
                                <div class="strength__content--bottom-text-area-top">
                                    <p class="strength__content--bottom-top">FC Agentだからできる</p>
                                    <h4 class="strength__content--bottom-title">本部ごとの<br class="sp-only">サポート体制など
                                        <br>開業後の不安を解消<span class="strength__exclamation-mark">！</span></h4>
                                </div>
                               <div class="strength__content--bottom-text-area-bottom">
                                    <p class="strength__content--bottom-bg-text">資料やメディアでは知れない情報</p>
                                    <p class="strength__content--bottom-text-b">第三者的立場で加盟検討者様に必要な情報を徹底調査。開業資金の交渉や運営強化もお手伝い！</p>
                                </div>
                            </div>
                            <figure class="strength__content--bottom-figure">
                                <picture class="strength__content--bottom-picture">
                                    <img class="strength__content--bottom-img" src="<?php echo get_template_directory_uri(); ?>/img/strengh-03.png" alt="提案する様子">
                                </picture>
                            </figure>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ------------------------------------
        私たちがご相談に乗ります
        ------------------------------------- -->
        <section class="advisor section-03">

            <div class="bg-container">
                <div class="bg-grid">
                    <span class="bg-line-left-2"></span>
                    <span class="bg-line-2"></span>
                    <span class="bg-line-2"></span>
                    <span class="bg-line-2"></span>
                    <span class="bg-line-2"></span>
                </div>
            </div>

            <div class="advisor__inner">
                <div class="title__wrap advisor__title">
                    <div class="title__en">
                        <div class="title__en--circle"></div>
                        <p class="title__en--text red">Advisor</p>
                    </div>
                    <div class="title__ja">
                        <p class="title__ja--top">FC Agentはプロ集団</p>
                        <h2 class="title__ja--bottom">私たちがご相談に乗ります</h2>
                    </div>
                </div>
                <div class="advisor__contents--wrap">
                    <!---->
                    <article class="advisor__content">
                        <div class="advisor__content--top">
                            <figure class="advisor__content--figure">
                                <img class="advisor__content--img" src="<?php echo get_template_directory_uri(); ?>/img/advisor-01.png" alt="">
                            </figure>
                        </div>
                        <div class="advisor__content--bottom">
                            <p class="advisor__content--name">柴山和哉</p>
                            <p class="advisor__content--text">FC業界歴10年以上の元FC比較メディア責任者。<br>どんなご質問でもお答えいたします。</p>
                        </div>
                    </article>

                    <!---->
                    <article class="advisor__content">
                        <div class="advisor__content--top">
                            <figure class="advisor__content--figure">
                                <img class="advisor__content--img" src="<?php echo get_template_directory_uri(); ?>/img/advisor-02.png" alt="">
                            </figure>
                        </div>
                        <div class="advisor__content--bottom">
                            <p class="advisor__content--name">中野喬文</p>
                            <p class="advisor__content--text">あなたにピッタリなFC本部様をご提案させていただきます。<br>どんな小さなご要望もお聞かせください。</p>
                        </div>
                    </article>
                    <!---->
                    <article class="advisor__content">
                        <div class="advisor__content--top">
                            <figure class="advisor__content--figure">
                                <img class="advisor__content--img" src="<?php echo get_template_directory_uri(); ?>/img/advisor-03.png" alt="">
                            </figure>
                        </div>
                        <div class="advisor__content--bottom">
                            <p class="advisor__content--name">大竹智也</p>
                            <p class="advisor__content--text">様々な業界の方と対話した経験と多様な業界知識とヒアリング能力を活かし、双方のニーズにマッチした結果をお約束します！</p>
                        </div>
                    </article>
                    <!---->
                    <article class="advisor__content">
                        <div class="advisor__content--top">
                            <figure class="advisor__content--figure">
                                <img class="advisor__content--img" src="<?php echo get_template_directory_uri(); ?>/img/advisor-04.png" alt="">
                            </figure>
                        </div>
                        <div class="advisor__content--bottom">
                            <p class="advisor__content--name">吉田優輔</p>
                            <p class="advisor__content--text">FC加盟検討者様にとことん寄り添ったご提案をしていきたいと考えております。<br>どんな不安でもご相談ください。</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ------------------------------------
        サービスの流れ
        ------------------------------------- -->
        <section class="flow section-02">

            <div class="bg-container">
                <div class="bg-grid">
                    <span class="bg-line-left"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                </div>
            </div>

            <div class="flow__inner">
                <div class="title__wrap flow__title">
                    <div class="title__en">
                        <div class="title__en--circle"></div>
                        <p class="title__en--text red">Flow</p>
                    </div>
                    <div class="title__ja">
                        <p class="title__ja--top">お問い合わせからFC本部商談までの</p>
                        <h2 class="title__ja--bottom">サービスの流れ</h2>
                    </div>
                </div>
                <div class="flow__wrap">
                    <ul class="flow__wrap--inner">
                        <!--STEP01-->
                        <li>
                            <dl class="flow__item">
                                <dt class="flow__item--title">
                                    <figure class="flow__icon">
                                        <p class="flow__icon-text">STEP 1</p>
                                        <img class="flow__icon-img" src="<?php echo get_template_directory_uri(); ?>/img/flow-ico-01.png" alt="">
                                    </figure>
                                    お問い合わせ
                                </dt>
                                <dd class="flow__item--text">フォームよりお問い合わせください。<br class="pc-only">アドバイザーがメールまたはお電話にてご連絡いたします。</dd>
                            </dl>
                        </li>
                        <!--STEP02-->
                        <li>
                            <dl class="flow__item">
                                <dt class="flow__item--title">
                                    <figure class="flow__icon">
                                        <p class="flow__icon-text">STEP 2</p>
                                        <img class="flow__icon-img" src="<?php echo get_template_directory_uri(); ?>/img/flow-ico-02.png" alt="">
                                    </figure>
                                    オンライン面談
                                </dt>
                                <dd class="flow__item--text">オンライン面談でヒアリングを行い、希望条件をお伺いし最適なFC本部をご紹介。<br class="pc-only">定期的に面談を実施し、ご希望やニーズに合わせたFC本部のご提案をいたします。</dd>
                            </dl>
                        </li>
                        <!--STEP03-->
                        <li>
                            <dl class="flow__item">
                                <dt class="flow__item--title">
                                    <figure class="flow__icon">
                                        <p class="flow__icon-text">STEP 3</p>
                                        <img class="flow__icon-img flow__icon-img-2" src="<?php echo get_template_directory_uri(); ?>/img/flow-ico-03.png" alt="">
                                    </figure>
                                    定期的にメルマガでの情報提供
                                </dt>
                                <dd class="flow__item--text">オンライン面談の他に、メールマガジンにてFC本部の情報を定期配信いたします。<br class="pc-only">興味があるFC本部がありましたら、LINEやメールにて質問や相談も可能です。</dd>
                            </dl>
                        </li>
                        <!--STEP04-->
                        <li>
                            <dl class="flow__item">
                                <dt class="flow__item--title">
                                    <figure class="flow__icon">
                                        <p class="flow__icon-text">STEP 4</p>
                                        <img class="flow__icon-img" src="<?php echo get_template_directory_uri(); ?>/img/flow-ico-04.png" alt="">
                                    </figure>
                                    FC本部との商談予約・商談
                                </dt>
                                <dd class="flow__item--text">当日はアドバイザーが商談同席も可能ですので、<br class="pc-only">聞きにくいことなども代行して商談を進めることが可能です。</dd>
                            </dl>
                        </li>
                        <!--STEP05-->
                        <li>
                            <dl class="flow__item">
                                <dt class="flow__item--title">
                                    <figure class="flow__icon">
                                        <p class="flow__icon-text">STEP 5</p>
                                        <img class="flow__icon-img flow__icon-img-2" src="<?php echo get_template_directory_uri(); ?>/img/flow-ico-05.png" alt="">
                                    </figure>
                                    商談後のヒアリング・再提案
                                </dt>
                                <dd class="flow__item--text">商談後にアドバイザーと振り返り面談を実施させていただきます。<br>商談にて不安に感じられたことや新たな検討軸ができた場合なども、<br class="pc-only">貴社担当のアドバイザーがしっかりとサポートさせていただきます。</dd>
                            </dl>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- ------------------------------------
        よくあるご質問
        ------------------------------------- -->
        <section class="faq section-03">

            <div class="bg-container">
                <div class="bg-grid">
                    <span class="bg-line-left-2"></span>
                    <span class="bg-line-2"></span>
                    <span class="bg-line-2"></span>
                    <span class="bg-line-2"></span>
                    <span class="bg-line-2"></span>
                </div>
            </div>

            <div class="faq__inner">
                <div class="title__wrap faq__title">
                    <div class="title__en">
                        <div class="title__en--circle"></div>
                        <p class="title__en--text red">FAQ</p>
                    </div>
                    <div class="title__ja">
                        <p class="title__ja--top">加盟検討企業様からの</p>
                        <h2 class="title__ja--bottom">よくあるご質問</h2>
                    </div>
                </div>
                <div class="faq-contents__wrap">
                    <!---->
                    <article class="faq--contents__item">
                        <div class="faq--contents__item--top">
                            <p class="faq--contents__item--top-text">紹介費用は無料ですか？</p>
                        </div>
                        <div class="faq--contents__item--line"></div>
                        <div class="faq--contents__item--bottom">
                            <div class="faq--contents__item--bottom-text-area">
                                <p class="faq--contents__item--bottom-title">はい。費用は一切いただきません。</p>
                                <p class="faq--contents__item--bottom-text">FC Agentは、加盟募集を行っているFC部様より頂く紹介手数料によりサービスが成り立っています。<br>ご利用いただくフランチャイズ加盟検討者様からは一切料金をいただいておりませんので安心してご利用ください。</p>
                            </div>
                        </div>
                    </article>
                    <!---->
                    <article class="faq--contents__item">
                        <div class="faq--contents__item--top">
                            <p class="faq--contents__item--top-text">FC Agentとは？何をしてくれる？</p>
                        </div>
                        <div class="faq--contents__item--line"></div>
                        <div class="faq--contents__item--bottom">
                            <div class="faq--contents__item--bottom-text-area">
                                <p class="faq--contents__item--bottom-title">検討者様のニーズを基に「失敗しないフランチャイズ選び」をサポートするサービスです。</p>
                                <p class="faq--contents__item--bottom-text">ご登録いただいた情報を基に弊社のアドバイザーが条件に合いそうなフランチャイズをご紹介いたします。もしご検討者様がさらに気になるようでしたら対象のFC本部との面談のセッティングや加盟に関するご相談も随時実施させていただきます。安心してフランチャイズに加盟頂くために精一杯サポートさせていただきます。</p>
                            </div>
                        </div>
                    </article>
                    <!---->
                    <article class="faq--contents__item">
                        <div class="faq--contents__item--top">
                            <p class="faq--contents__item--top-text">まだ加盟するかどうかは決めていませんが登録だけすることは可能ですか？</p>
                        </div>
                        <div class="faq--contents__item--line"></div>
                        <div class="faq--contents__item--bottom">
                            <div class="faq--contents__item--bottom-text-area">
                                <p class="faq--contents__item--bottom-title">もちろん可能です。登録いただければ最新のフランチャイズ情報が届きます。</p>
                                <p class="faq--contents__item--bottom-text">フランチャイズと言っても1,000以上のブランドがあるのでしっかり検討しましょう。下記に登録していただいた方には、FC Agentでしかご紹介できない情報などをメルマガやLINEでお送りいたします。</p>
                            </div>
                        </div>
                    </article>
                    <!---->
                    <article class="faq--contents__item">
                        <div class="faq--contents__item--top">
                            <p class="faq--contents__item--top-text">資料だけ見ることも可能ですか？</p>
                        </div>
                        <div class="faq--contents__item--line"></div>
                        <div class="faq--contents__item--bottom">
                            <div class="faq--contents__item--bottom-text-area">
                                <p class="faq--contents__item--bottom-title">可能です。遠慮なくお申し付けください。</p>
                                <p class="faq--contents__item--bottom-text">弊社がご紹介できるフランチャイズの情報はできるだけ細かく、わかりやすいように弊社が作成しています。アドバイザーとの面談時に使用する資料ですが、面談より前に資料が見てみたい場合はメールやお電話、LINEなどで直接スタッフにお申し付けください。なお、資料はPDFデータにてお送りいたします。</p>
                            </div>
                        </div>
                    </article>
                    <!---->
                    <article class="faq--contents__item">
                        <div class="faq--contents__item--top">
                            <p class="faq--contents__item--top-text">既存事業とシナジーがあるフランチャイズが良いのですが…</p>
                        </div>
                        <div class="faq--contents__item--line"></div>
                        <div class="faq--contents__item--bottom">
                            <div class="faq--contents__item--bottom-text-area">
                                <p class="faq--contents__item--bottom-title">可能です。ご要望に合わせてご提案いたします。</p>
                                <p class="faq--contents__item--bottom-text">弊社のアドバイザーが貴社の事業をヒアリングさせていただき、様々な角度から相乗効果が得られそうなフランチャイズを探し、複数ご提案いたします。場合によっては貴社のことを理解するため、ご訪問させていただく場合もございます。</p>
                            </div>
                        </div>
                    </article>
                    <!---->
                    <article class="faq--contents__item">
                        <div class="faq--contents__item--top">
                            <p class="faq--contents__item--top-text">すでにいくつかのフランチャイズを検討していますが、本当に合っているのか不安です</p>
                        </div>
                        <div class="faq--contents__item--line"></div>
                        <div class="faq--contents__item--bottom">
                            <div class="faq--contents__item--bottom-text-area">
                                <p class="faq--contents__item--bottom-title">抱えられている不安要素を全てお話しください！</p>
                                <p class="faq--contents__item--bottom-text">すでに検討しているフランチャイズでも、まだ検討していなかったフランチャイズでも、不安要素が極力低くなるよう担当アドバイザーが支援します。</p>
                            </div>
                        </div>
                    </article>
                    <!---->
                    <article class="faq--contents__item">
                        <div class="faq--contents__item--top">
                            <p class="faq--contents__item--top-text">アドバイザーは専任ですか？</p>
                        </div>
                        <div class="faq--contents__item--line"></div>
                        <div class="faq--contents__item--bottom">
                            <div class="faq--contents__item--bottom-text-area">
                                <p class="faq--contents__item--bottom-title">はい。貴社に専任のアドバイザーがつきます。</p>
                                <p class="faq--contents__item--bottom-text">FC本部様との個別面談にも専任のアドバイザーが同席し、貴社が聞きづらいことなども弊社より質問したりすることも可能です。</p>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ------------------------------------
        コンタクト-02
        ------------------------------------- -->
        <section class="contact-02 pc-only" id="contact-02">
            
            <div class="bg-container">
                <div class="bg-grid">
                    <span class="bg-line-left-3"></span>
                    <span class="bg-line-3"></span>
                    <span class="bg-line-3"></span>
                    <span class="bg-line-3"></span>
                    <span class="bg-line-3"></span>
                </div>
            </div>

            <div class="contact-02--wrap">
                <div class="contact-02__top">
                        <p class="contact-02__top--text">専門のアドバイザーがご返信いたします</p>
                        <p class="contact-02__top--title">まずは<span class="red">無料登録</span>でオンライン相談</p>
                    <div class="contact-02__icon">
                        <p class="contact-02__icon--text">1分で登録完了</p>
                        <p class="contact-02__icon--text-yellow yellow">サービスは<br><span class="contact-02__icon--text-yellow-l">全て無料!!</span></p>
                    </div>
                </div>
                
                <!-- --------------- フォーム --------------- -->
                <div class="contact-02__form--wrap">
                <?php echo do_shortcode('[contact-form-7 id="2e67d53" title="コンタクトフォーム 2"]'); ?>
                    <!-- <form class="contact-02__form" action="">
                        <div class="contact-02__inner">
                            <div class="contact-02-box__item">
                                <label class="contact-02--label" for="company">会社名</label>
                                <input class="contact-02-box__item--input" type="text" name="company" placeholder="例）株式会社リードエフシー">
                            </div>
                            <div class="contact-02-box__item">
                                <label class="contact-02--label" for="name">お名前</label>
                                <input class="contact-02-box__item--input" type="text" name="name" placeholder="例）山田太郎">
                            </div>
                            <div class="contact-02-box__item contact-02-box__item--bg-none">
                                <label class="contact-02--label" for="job_title">役職</label>
                                <div class="contact-02--radio-wrap">
                                    <fieldset class="radio-2">
                                        <label>
                                            <input type="radio" name="radio-2" checked/>
                                            代表
                                        </label>
                                        <label>
                                            <input type="radio" name="radio-2"/>
                                            担当者
                                        </label>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="contact-02-box__item">
                                <label class="contact-02--label" for="tel">電話番号</label>
                                <input class="contact-02-box__item--input" type="tel" name="tel" placeholder="例）0522127284（半角数字、ハイフンなし）">
                            </div>
                            <div class="contact-02-box__item">
                                <label class="contact-02--label" for="email">メールアドレス</label>
                                <input class="contact-02-box__item--input" type="mail" name="email" placeholder="例）info@fc-agent.jp">
                            </div>
                            <div class="contact-02-box__item contact-02-box__item-02">
                                <label class="contact-02--label" for="opening-capital">開業資金</label>
                                <select class="contact-02-box__item--select" type="mail" name="opening-capital">
                                    <option value="0">選択してください</option>
                                    <option value="1">選択肢1</option>
                                    <option value="2">選択肢2</option>
                                    <option value="3">選択肢3</option>
                                </select>
                            </div>
                        </div>
                        <div class="contact-02__bottom--wrap">
                            <div class="contact-02__bottom">
                                <label class="contact-02__bottom--check-label">
                                    <input class="contact-02__bottom--checkbox" type="checkbox" name="checkbox[data][]" value="メールを受け取る">
                                    <span class="contact-02__bottom--check-text">フランチャイズ情報メールを受け取る</span>
                                </label>
                                <div class="contact-02__bottom--link">
                                    <a class="contact-02__bottom--link-item" href="https://fc-agent.jp/terms/" target="_blank">利用規約</a>
                                    <span>および</span>
                                    <a class="contact-02__bottom--link-item" href="https://fc-agent.jp/privacy/" target="_blank">プライバシーポリシー</a>
                                </div>
                            </div>
                        </div>
                        <div class="contact-02__button-bg">
                            <button class="contact-02__button" type="submit" name="submitConfirm" value="confirm">同意して次へ<img src="<?php //echo get_template_directory_uri(); ?>/img/contact-btn-arrow.png">
                            </button>
                        </div>
                    </form> -->
                </div>
            </div>
        </section>

        <section class="contact section-01 sp-only">
            <div class="contact__wrap">
                <div class="contact__title">
                    <p class="contact__title--top">専門のアドバイザーが<br class="pc-only">ご返信いたします。</p>
                    <h2 class="contact__title--main">まずは<span class="red">無料登録</span>で<br class="sp-only">LINE・オンライン相談</h2>
                    <p class="contact__title--bottom">1分で登録完了</p>
                </div>

                <!-- --------------- フォーム --------------- -->
                <div class="contact__form--wrap">
                    <?php echo do_shortcode('[contact-form-7 id="39a35f8" title="コンタクトフォーム 1"]'); ?>
                    <!-- <form class="contact__form" action="">
                        <div class="contact__inner">
                            <div class="contact-box__item">
                                <input class="contact-box__item--input" type="text" id="company" name="company" placeholder="会社名">
                            </div>
                            <div class="contact-box__item">
                                <input class="contact-box__item--input" type="text" id="name" name="name" placeholder="お名前">
                            </div>
                            <div class="contact-box__item contact-box__item--bg-none">
                                <fieldset class="radio-1">
                                    <label>
                                        <input type="radio" name="radio-1" checked/>
                                        代表
                                    </label>
                                    <label>
                                        <input type="radio" name="radio-1"/>
                                        担当者
                                    </label>
                                </fieldset>
                            </div>
                            <div class="contact-box__item">
                                <input class="contact-box__item--input" type="tel" id="tel" name="tel" placeholder="電話番号">
                            </div>
                            <div class="contact-box__item">
                                <input class="contact-box__item--input" type="mail" id="email" name="email" placeholder="メールアドレス">
                            </div>
                            <div class="contact-box__item contact-box__item-02">
                                <select class="contact-box__item--select" type="mail" id="opening-capital" name="opening-capital">
                                    <option value="0">開業資金</option>
                                    <option value="1">選択肢1</option>
                                    <option value="2">選択肢2</option>
                                    <option value="3">選択肢3</option>
                                </select>
                            </div>
                        </div>
                        <div class="contact__bottom">
                            <label class="contact__bottom--check-label">
                                <input class="contact__bottom--checkbox" type="checkbox" name="checkbox[data][]" value="メールを受け取る" id="contact__bottom--check">
                                <span class="contact__bottom--check-text">フランチャイズ情報メールを受け取る</span>
                            </label>
                            <div class="contact__bottom--link">
                                <a class="contact__bottom--link-item" href="https://fc-agent.jp/terms/" target="_blank">利用規約</a>
                                <span>および</span>
                                <a class="contact__bottom--link-item" href="https://fc-agent.jp/privacy/" target="_blank">プライバシーポリシー</a>
                            </div>
                        </div>
                        <div class="contact__button-bg">
                            <button class="contact__button" type="submit" name="submitConfirm" value="confirm">同意して次へ<img src="<?php echo get_template_directory_uri(); ?>/img/contact-btn-arrow.png">
                            </button>
                        </div>
                    </form> -->
                </div>
            </div>
        </section>

        <!-- ------------------------------------
        運営会社
        ------------------------------------- -->
        <section class="info section-02">

            <div class="bg-container">
                <div class="bg-grid">
                    <span class="bg-line-left"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                    <span class="bg-line"></span>
                </div>
            </div>
            
            <div class="info__inner">
                <div class="title__wrap info__title">
                    <div class="info__title-en--circle"></div>
                    <h2 class="info__title--ja">運営会社</h2>
                    <p class="info__title--en red">Company info</p>
                </div>

                <table class="info__wrap">
                    <tr class="info__row">
                      <th class="info__content-title">社名</th>
                      <td class="info__content-text">株式会社LeadFC［リードエフシー］</td>
                    </tr>
                    <tr class="info__row">
                      <th class="info__content-title">代表者</th>
                      <td class="info__content-text"> 共同代表　早田 亮  / 柴山和哉 </td>
                    </tr>
                    <tr class="info__row">
                      <th class="info__content-title">所在地</th>
                      <td class="info__content-text">〒461-0008　愛知県名古屋市東区武平町5-1 名古屋栄ビルディング9階<br class="tb-only-2">
                        <a class="map-link" href="https://www.google.com/maps/place/%E3%80%92461-0008+%E6%84%9B%E7%9F%A5%E7%9C%8C%E5%90%8D%E5%8F%A4%E5%B1%8B%E5%B8%82%E6%9D%B1%E5%8C%BA%E6%AD%A6%E5%B9%B3%E7%94%BA%EF%BC%95%E4%B8%81%E7%9B%AE%EF%BC%91+%E5%90%8D%E5%8F%A4%E5%B1%8B%E6%A0%84%E3%83%93%E3%83%AB%E3%83%87%E3%82%A3%E3%83%B3%E3%82%B0+9/@35.169882,136.9096613,412m/data=!3m1!1e3!4m5!3m4!1s0x600370d0dfe780b5:0xb359a99110d06a0b!8m2!3d35.1697894!4d136.9102119?entry=ttu&g_ep=EgoyMDI1MDYzMC4wIKXMDSoASAFQAw%3D%3D" target="_blank">【 <span class="under-line">google map</span> 】</a>
                      </td>
                    </tr>
                    <tr class="info__row">
                      <th class="info__content-title">代表番号</th>
                      <td class="info__content-text">052-212-7284</td>
                    </tr>
                    <tr class="info__row">
                      <th class="info__content-title">設立年月日</th>
                      <td class="info__content-text">2025年2月14日</td>
                    </tr>
                    <tr class="info__row">
                      <th class="info__content-title">資本金</th>
                      <td class="info__content-text"> 1,000,000円 </td>
                    </tr>
                </table>
            </div>
        </section>

<?php get_footer();?>
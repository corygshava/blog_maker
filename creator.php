<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>hyper_Bloggg</title>

	<meta name="csrf-token" content="tUB1qja4zG1qTdeYxibSJfCmdxYR1nnDcKjrKL0t">

	<link rel="stylesheet" href="./cbl/_assets/_vendor/BS4/css/bootstrap.min.css">
	<link rel="stylesheet" href="./cbl/_assets/css/fa-all.css">
	<link rel="stylesheet" href="./cbl/_assets/css/w3.css">
	<link rel="stylesheet" href="./cbl/_assets/css/coryG_UIOps.css">
	<link rel="stylesheet" href="./cbl/_assets/css/coryG_base.css">
	<link rel="stylesheet" href="./cbl/_assets/css/fonts.css">
	<link rel="stylesheet" href="./cbl/_assets/css/animate.css">
	<link rel="stylesheet" href="./cbl/_assets/css/mediaoptima.css">
	<link rel="stylesheet" href="_local/css/mystyles.css">

	<link rel="stylesheet" type="text/css" href="_local/css/my_styles.css">

	<script src="./cbl/_assets/_vendor/misc/jquery-3.6.0.min.js"></script>
	<script src="./cbl/_assets/_vendor/misc/popper.min.js"></script>
	<script src="./cbl/_assets/_vendor/BS4/js/bootstrap.min.js"></script>
	<script src="./cbl/_assets/_vendor/misc/html2canvas.min.js"></script>
	<script src="./cbl/_assets/_vendor/misc/jspdf.umd.min.js"></script>
	<script src="./cbl/_assets/_vendor/misc/qrcode.min.js"></script>
	<script src="./cbl/_assets/js/chart.js"></script>
	<script src="./cbl/_assets/js/SuperScript.js"></script>
	<script src="./cbl/_assets/js/toappend.js"></script>

	<script src="./cbl/_assets/js/anims.js"></script>
	<script src="./cbl/_assets/js/coryG_UIOps.js"></script>
	<script src="./cbl/_assets/js/customalerter.js"></script>
	<script src="./cbl/_assets/js/super_encryptor.js"></script>
	<script src="./cbl/_assets/js/app.js"></script>
	<script src="./cbl/_assets/_vendor/misc/marked.min.js"></script>

	<script src="./_local/js/tmp_classes.js"></script>

	<style>
		.content{
			max-width: 1300px;
			margin: 10px auto;
			display: flex;
			flex-direction: row;
		}
		aside{
			flex: 0 1 300px;
			/* border: 1px solid red; */
		}
		main {
			flex: 1 1 700px;
			/* border: 1px solid gold; */
			padding: 24px 16px;
			display: flex;
			flex-direction: column;
			justify-content: flex-start;
			gap: 8px;
			height: 96vh;
			overflow: auto;
		}

		.adv-toggle{
			border-radius: 8px;
			width: 100%;
		}
		.adv-toggle:not(.collapsed) [data-subrole="myicon"]{
			rotate: 180deg;
		}
		.code-area{
			background-color: #111;
			color: var(--seccolor);
			font-weight: 900;
		}

		/* stats area */
			.stat-card{
				display: flex;
			}
			.stat-card .stat-icon {display: none}
			.stat-card .stat-info {
				display: flex;
				justify-content: space-between;
				width: 100%;
				gap: 8px;
				margin-bottom: 3px;
				padding: 8px 12px;
				border-bottom: 1px solid var(--clr-border);
			}
			.stat-card:last-child .stat-info {
				border: none;
			}
			.stat-card .stat-info .stat-value{
				/*font-size: 2rem;*/
				color: var(--themecolor);
			}

		/* blog cards */
			.blog-grid {
				display: grid; 
				grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
				gap: 30px; 
				padding: 12px
			}
			.blog-card .card-meta {
				display: flex;
				justify-content: space-between;
				align-items: center;
				font-size: 0.8rem;
			}

		/* clanker code */

			.blog-card {
				background: var(--clr-panelbg2);
				border-radius: 30px; overflow: hidden;
				box-shadow: var(--shadow-soft); transition: all 0.3s cubic-bezier(0.23, 1, 0.32, 1);
				cursor: pointer; display: flex; flex-direction: column;
			}
			.blog-card:hover { transform: translateY(-6px); box-shadow: 0 20px 50px -10px rgba(0,0,0,0.15); }

			.blog-card-img-wrap { position: relative; height: 180px; overflow: hidden; }
			.blog-card-img {
				width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s;
			}
			.blog-card:hover .blog-card-img { transform: scale(1.06); }
			.blog-card-img-placeholder {
				width: 100%; height: 100%;
				background: linear-gradient(135deg, #FF9A9E 0%, #FECFEF 100%);
				display: flex; align-items: center; justify-content: center;
				color: white; font-size: 42px;
			}
			.blog-card-img-count {
				position: absolute; bottom: 12px; right: 12px;
				background: rgba(45,55,72,0.85); color: white;
				padding: 5px 12px; border-radius: 10px; font-size: 12px; font-weight: 700;
			}

			.blog-card-body { padding: 24px; flex: 1; display: flex; flex-direction: column; }
			.blog-card-title { font-weight: 800; font-size: 18px; margin-bottom: 8px; }
			.blog-card-text {
				color: var(--text-muted); font-size: 13px; font-weight: 500;
				line-height: 1.6; margin-bottom: 16px; flex: 1;
				display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;
			}

			.blog-card-date { font-size: 0.8rem; color: var(--text-muted); font-weight: 600; }
			.blog-card-actions button {
				width: 34px; height: 34px; border-radius: 12px; border: none;
				background: rgba(248,245,250,1); color: var(--text-muted);
				transition: all 0.2s; font-size: 13px; margin-left: 6px;
			}

			.badge-code { background: #FEF3C7; color: #92400E; font-size: 10px; font-weight: 700; padding: 4px 8px; border-radius: 8px; }
			.badge-typ { background: var(--theme-glass); color: var(--themecolor); font-size: 10px; font-weight: 700; padding: 4px 8px; border-radius: 8px; }

		/* blogs screen area */
			.blogs_screen{
				position: relative;
				overflow: auto;
				--h: 92vh;
				overflow-x: hidden;
			}
			.blogs_screen .blogs_reader{
				/*opacity: 0;*/
				translate: 100% 0px;
				pointer-events: none;
				position: absolute;
				width: 100%;
				/*height: var(--h);*/
				background: var(--clr-bg);
				top: 0;
				padding: 12px;
			}
			.blogs_screen .blogs_reader.show{
				translate: 0 0px;
				opacity: 1;
				pointer-events: all;
				display: flex;
				flex-direction: column;
			}
			.blogs_screen:has(.blogs_reader.show) .blogs_holder{
				height: calc(var(--h) - 20vh);
				overflow: hidden;
				opacity: 0;
				pointer-events: none;
				transition: 1ms !important;
			}
	</style>
</head>

<body>
	<div class="flowline gap-sm spacy-tn" style="position: fixed;bottom: 0;left: 0;z-index: 3;">
		<button class="btn circle_btn altmodetxt bg-dark" data-myclass="btn circle_btn" data-runme="toggle_ui_mode" id="mode_indicator"><i class="fa fa-moon"></i></button>
	</div>

	<div class="container-fluid">
		<div class="content">
			<aside>
				<div class="spacy-sm">
					<h2>_hyperBloggg</h2>
					<p>an app for making blogs and stuff</p>
				</div>
				<div class="spacy-sm" data-role="blogs_stats">
					<b>blogs:</b><span>4</span><br>
					<b>images:</b><span>4</span><br>
					<b>scripts:</b><span>4</span><br>
					<b>images (this one):</b><span>4</span><br>
					<b>has script:</b><span>yes</span><br>
				</div>
			</aside>
			<main>
				<div class="flowline spread centerline">
					<span class="h2" style="opacity: 0;">Blogs</span>
					<div style="min-width: 150px">
						<button class="mybtn primary" data-toggle="modal" data-target="#add_edit_modal"><i class="fa fa-plus"></i> add new</button>
					</div>
				</div>

				<!-- <div class="dyna_ui" data-role="dynamic_ui"></div> -->
				<div data-role="filters_container"></div>
				<!-- <div data-role="blogs_stats"></div> -->
				<div class="blogs_screen">
					<div data-role="overview_container"></div>
					<div class="blogs_holder blog-grid" data-role="blogs_lister"></div>
					<div class="blogs_reader slide-r" data-role="blog_page">
						<span class="h3">Blog Title</span>
						<div>
							<p>this is the content of the blog</p>
						</div>
					</div>
				</div>
			</main>
		</div>
	</div>

	<div class="modal fade" id="add_edit_modal" tabindex="-1" data-role="add_edit_modal">
		<div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
			<div class="modal-content panelbg2">
				<div class="modal-header">
					<h5 class="modal-title"><span class="h3" id="modalTitle">New Blog Post</span></h5>
					<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
				</div>
				<div class="modal-body">
					<form data-onsubmit="add_edit_blog_post" data-blockdefault="yes" data-role="add_edit_form">
						<input type="hidden" id="edit_id" name="edit_id">

						<div class="form-group">
							<label class="form-label" for="blog_title">Heading</label>
							<input type="text" id="blog_title" name="blog_title" class="form-control-custom" placeholder="An interesting title..." required>
						</div>

						<div class="form-group">
							<label class="form-label" for="blog_body">Body</label>
							<textarea id="blog_body" name="blog_body" class="form-control-custom" rows="6" placeholder="Write your story here..." required></textarea>
						</div>

						<div class="form-group w3-hide">
							<label class="form-label">Images</label>
							<div class="drop-zone" id="dropZone">
								<i class="fas fa-cloud-upload-alt fa-2x mb-2 d-block"></i>
								Click or drag images here to upload
								<input type="file" id="imgInput" name="imgInput" accept="image/*" multiple hidden>
							</div>
							<div class="preview-grid" id="previewGrid"></div>
						</div>

						<div class="form-group mb-4">
							<button class="adv-toggle collapsed mybtn sm w3-grey modetxt_" type="button" data-toggle="collapse" data-target="#advCollapse">
								<i class="fas fa-code"></i> Advanced options
								<i data-subrole="myicon" class="fa fa-chevron-down"></i>
							</button>
							<div class="collapse mt-3 border themeround" id="advCollapse">
								<div class="px-2 pt-2">
									<label class="form-label">document type</label>
									<div class="radio_group">
										<label class="radio_holder" for="dtype1">
											<input type="radio" id="dtype1" name="doctype" value="text" checked>
											<i class="fa fa-file mr-1"></i>Plain text
										</label>
										<label class="radio_holder" for="dtype2">
											<input type="radio" id="dtype2" name="doctype" value="md">
											<i class="fa fa-file-pdf mr-1"></i> Markdown
										</label>
									</div>
								</div>
								<div class="px-2 pt-2 pb-4">
									<label class="form-label" for="blog_code">Custom JS block for this blog only</label>
									<textarea id="blog_code" name="blog_code" class="form-control-custom code-area" rows="5" placeholder="// This JavaScript runs only when this blog is opened&#10;console.log('Hello from this blog!');"></textarea>
									<small class="text-muted d-block mt-2 w3-text-orange"><b><i class="fas fa-exclamation-triangle mr-1"></i> Code runs in the user's browser when the blog is opened.</b></small>
								</div>
							</div>
						</div>


						<div class="flowline right centerline">
							<button class="mybtn outline" data-dismiss="modal" type="button">
								cancel
							</button>
							<button class="mybtn primary" id="submitBlog">
								Add It
							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<script>
		let blog_page_ui = undefined;
		let ui_load_instance = undefined;
		let timeranges = [
			"today",
			"yesterday",
			// "juzi",
			"this_week",
			"this_month",
			"this_year",
			"last_week",
			"last_month",
			"last_year",
			"lifetime"
		];
		let routeAtlas = {
			"delete_blog" : "./cnt/Blog/delete",
			"add_edit_blog" : './op/add_edit_blog',
			"get_all_blogs" : './cnt/blog/get_all',
			"get_all_blogs_stats" : './cnt/Blog/get_all_stats',
		};

		window['add_edit_blog_post'] = (el) => {
			console.log(el);
			console.log('formdata', getFormdata(el));
			console.log('text_fields', get_text_fields(el));

			let fobj = get_text_fields(el);
			let fdata = getFormdata(el);
			let path = routeAtlas['add_edit_blog'];

			const send_it = () => {
				window[fetch_bypass_fyls](path,fdata,'POST',true,true).then(r => {
					responseHandler(r,my_afterfx,r);
				});
			}

			const my_afterfx = (d) => {
				hide_blog_ui(true);
				el.reset();
				refreshData_2();
				$("#add_edit_modal").modal('hide');
			}

			send_it();
		}

		window['start_stuff'] = () => {
			let path = routeAtlas['get_all_blogs'];
			let statspath = routeAtlas['get_all_blogs_stats'];
			let fdata = {};

			blog_page_ui = document.querySelector('[data-role="blog_page"]');

			let d_config = {
				name: 'All blogs',
				entity_name: 'All blogs',
				apiEndpoint: path,
				statsEndpoint: statspath,

				// uis
				ui_display: '[data-role="blogs_lister"]',
				ui_overview: '[data-role="overview_container"]',
				// ui_sortHead: '#notes_container [data-role="sorter_container"]',
				ui_filterContainer: '[data-role="filters_container"]',
				ui_stats: '[data-role="blogs_stats"]',
				ui_searchinput: 'input[data-role="searchinput"]',

				enableSort: false,
				enableFilters: false,
				enableStats: true,
				enableSearch: true,
				// enableOverview: true,

				columns: [
					{
						title: 'title',
						data: 'title',
						sortable: true,
					},
					{
						title: 'body',
						data: 'body',
					},
					{
						title: 'Created At',
						data: 'created_at',
						sortable: true,
					},
					{
						title: 'Updated At',
						data: 'updated_at',
						sortable: true,
					},
				],

				filters: [
				],

				itemRenderer: (data, id) => {return render_blog(data, id);},
				statsRowRenderer: (item, id) => {return render_stat(item, id);}
			};

			let t = classes.get('DataDis');
			ui_load_instance = new t(d_config);

			// get_blogs();
		}

		function render_blog(data, n) {
			// return mekStandin('working on it');
			let codebadge = data.xtracode == null || data.xtracode == '' ?
				`` : 
				mekTag('span',`${mekTag('i','','fas fa-code mr-1')} custom JS`,"badge-code mt-1 d-inline-block")
			;
			let tdata = 
				data.doctype == null ? 
					['fa fa-question','no idea'] :
					(data.doctype == 'text' ? 
						['fa fa-file', 'plain text'] : 
						['fa fa-file-pdf', 'markdown']
					)
			;
			let typicon = mekTag('span',`${mekTag('i','',tdata[0])} ${tdata[1]}`,"badge-typ mt-1 d-inline-block");

			let bodytxt = data.doctype == 'md' ?
				marked.parse(data.body) :
				data.body
			;
			bodytxt = data.body;

			let outht = `
				<div class="blog-card slide-up" data-recid="${data.id}" onclick="blog_click(this,event)" style="${mekstagger(200,n)}">
					<div class="blog-card-img-wrap w3-hide">
						<div class="blog-card-img-placeholder"><i class="${data.icon}"></i></div>
					</div>
					<div class="blog-card-body">
						<div class="blog-card-title flowline spread">
							<div>${data.title}</div>
							<div>
								${codebadge}
								${typicon}
							</div>
						</div>
						<div class="blog-card-text">${bodytxt}</div>
						<div class="card-meta">
							<div class="flowline spread gap-sm">
								<div class="text-muted"><i class="far fa-calendar mr-1"></i>${formatDate1(data.created_at, true)}</div>
							</div>
							<div class="card-actions">
								<button class="mybtn sm outline" title="Edit" data-recid="${data.id}" data-runme="init_edit_rec"><i class="fas fa-pen"></i></button>
								<button class="mybtn sm w3-red" title="Delete" data-recid="${data.id}" data-runme="delete_rec"><i class="fas fa-trash-alt"></i></button>
							</div>
						</div>
					</div>
				</div>
			`;

			return outht;
		}
		function render_stat(item, n) {
			let cap = item.label;

			if(item.pluralize){
				cap = plural(item.label, item.value);
			}

			let outht = `
				<div class="stat-card slide-up" style="${mekstagger(200,n)}">
					<div class="stat-icon stat">
						<i class="${item.icon}"></i>
					</div>
					<div class="stat-info">
						<b>${cap}</b>
						<b class="stat-value">${item.value}</b>
					</div>
				</div>
			`;
			return outht;
		}
		function blog_click(el, e) {
			console.log(e,el);

			if(e.target.closest('.card-actions')){
				// alert_danger('action clicked');
				return;
			}

			let id = el.dataset.recid;
			let rec = ui_load_instance.getrec(id);

			console.log("record",rec);

			blog_ui = (r) => {
				let props_close = {
					_props: `onclick="hide_blog_ui(true)"`,
					// icon: "fa-times",
					caption: "close",
					_class: "sm primary",
				};
				let props_edit = {
					_props: `onclick="init_edit_rec(this)" data-recid="${rec.id}"`,
					// icon: "fa-times",
					caption: "edit",
					_class: "sm outline",
				};
				let props_delete = {
					_props: `data-runme="delete_rec" data-recid="${rec.id}"`,
					// icon: "fa-times",
					caption: "delete",
					_class: "sm w3-red w3-hover-dark-red",
				};

				let scriptsht = ``;

				if(r.xtracode != null || r.xtracode != ''){
					let n_id = `scr_${mekRandomString(7)}`;
					let scr = mekTag('div','','',`data-role="runtime_scripts" id="${n_id}"`);

					scriptsht = scr;

					setTimeout(() => {
						setupscript(`#${n_id}`,r.xtracode);
					}, 400);
				}

				let bodytxt = r.doctype == 'md' ?
					marked.parse(r.body) :
					r.body
				;

				return `
					<div class="w3-display-topright flowline right spacy-sm gap-tn">
						${mekButton(props_edit)}
						${mekButton(props_delete)}
						${mekButton(props_close)}
					</div>
					<span class="h3">${r.title}</span>
					<div>
						<p>${bodytxt}</p>
					</div>
					${scriptsht}
				`;
			}

			if(blog_page_ui != undefined){
				blog_page_ui.innerHTML = blog_ui(rec);
				blog_page_ui.classList.add('show');
				refreshUI(200);
			} else {
				alert_danger('no blog page ui found');
			}
		}

		function hide_blog_ui(con = true) {
			let cls = con ? 'remove' : 'add';
			blog_page_ui.classList[cls]('show');
		}

		function delete_rec(el) {
			let id = el.dataset.recid;
			let rec = ui_load_instance.getrec(id);

			// console.log('running deletion on record', rec);

			const confirm_it = () => {
				let con = `this action will delete this entry forever ${mekBold('(a very long time)')}<br><br>Are you sure?`;
				confirmAction('delete entry',mekTag('p',con),() => {
					delete_it();
				});
			};

			const delete_it = () => {
				let pld = {
					recid: rec.id,
				};

				window[fetch_bypass](routeAtlas['delete_blog'],pld,'POST').then(d => {
					responseHandler(d,afterward,d);
				});
			}

			const afterward = () => {
				hide_blog_ui(true);
				refreshData_2();
			}

			if(rec == null){
				alert_danger('invalid record');
			} else {
				confirm_it();
			}
		}

		function init_edit_rec(el) {
			let theform = document.querySelector('[data-role="add_edit_form"]');
			let themodal = document.querySelector('[data-role="add_edit_modal"]');
			theform.reset();

			let id = el.dataset.recid;
			let rec = ui_load_instance.getrec(id);

			if(rec == undefined){
				alert_danger('invalid record');
				return;
			}

			$('[data-role="add_edit_modal"]').modal('show');

			let dtype = rec.doctype == undefined ? 'text' : rec.doctype;
			themodal.querySelector('.modal-title').innerHTML = mekTag('span','Edit blog entry','h3');
			theform.edit_id.value = id;
			theform.blog_title.value = rec.title;
			theform.blog_body.value = rec.body;
			theform.blog_code.value = rec.xtracode;
			theform.doctype.value = dtype;
		}

		// utils
			function setupscript(who,code){
				let ui = who == undefined ? undefined : document.querySelector(who);

				if(ui == undefined){
					alert_danger('invalid element');
					return;
				}

				let code_ui = document.createElement('script');
				code_ui.textContent = code;

				ui.appendChild(code_ui);
			}

		callOnLoad.push({act: setup_uimode});
		callOnLoad.push({act: start_stuff});
	</script>
</body>

</html>
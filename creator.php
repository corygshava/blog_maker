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

	<link rel="stylesheet" type="text/css" href="_local/css/inter_slop.css">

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

		/* clanker code */
			.blog-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px; }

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
			.blog-card-meta { display: flex; justify-content: space-between; align-items: center; }
			.blog-card-date { font-size: 12px; color: var(--text-muted); font-weight: 600; }
			.blog-card-actions button {
				width: 34px; height: 34px; border-radius: 12px; border: none;
				background: rgba(248,245,250,1); color: var(--text-muted);
				transition: all 0.2s; font-size: 13px; margin-left: 6px;
			}

			.badge-code { background: #FEF3C7; color: #92400E; font-size: 10px; font-weight: 700; padding: 4px 8px; border-radius: 8px; }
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
					<span class="h2">Blogs</span>
					<div style="min-width: 150px">
						<button class="mybtn primary" data-toggle="modal" data-target="#addEditBlogModal"><i class="fa fa-plus"></i> add new</button>
					</div>
				</div>

				<!-- <div class="dyna_ui" data-role="dynamic_ui"></div> -->
				<div data-role="filters_container"></div>
				<div data-role="overview_container"></div>
				<!-- <div data-role="blogs_stats"></div> -->
				<div class="blogs_holder blog-grid" data-role="blogs_lister"></div>
				<div class="blogs_reader" data-role="blog_page"></div>
			</main>
		</div>
	</div>

	<div class="modal fade" id="addEditBlogModal" tabindex="-1">
		<div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
			<div class="modal-content panelbg2">
				<div class="modal-header">
					<h5 class="modal-title"><span class="h3" id="modalTitle">New Blog Post</span></h5>
					<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
				</div>
				<div class="modal-body">
					<form data-onsubmit="add_edit_blog_post" data-blockdefault="yes">
						<input type="hidden" id="editRecId" name="edit_id">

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
							<div class="collapse mt-3" id="advCollapse">
								<label class="form-label" for="blog_code">Custom JS block for this blog only</label>
								<textarea id="blog_code" name="blog_code" class="form-control-custom code-area" rows="5" placeholder="// This JavaScript runs only when this blog is opened&#10;console.log('Hello from this blog!');"></textarea>
								<small class="text-muted d-block mt-2 w3-text-orange"><b><i class="fas fa-exclamation-triangle mr-1"></i> Code runs in the user's browser when the blog is opened.</b></small>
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

		window['add_edit_blog_post'] = (el) => {
			console.log(el);
			console.log('formdata', getFormdata(el));
			console.log('text_fields', get_text_fields(el));

			let fobj = get_text_fields(el);
			let fdata = getFormdata(el);
			let path = './op/add_edit_blog';

			const send_it = () => {
				window[fetch_bypass_fyls](path,fdata,'POST',true,true).then(r => {
					responseHandler(r,my_afterfx,r);
				});
			}

			const my_afterfx = (d) => {
				el.reset();
				refreshData_2();
				$("#addEditBlogModal").modal('hide');
			}

			send_it();
		}

		window['start_stuff'] = () => {
			let path = './cnt/blog/get_all';
			let fdata = {};

			let d_config = {
				name: 'All blogs',
				entity_name: 'All blogs',
				apiEndpoint: './cnt/Blog/get_all',
				statsEndpoint: './cnt/Blog/get_all_stats',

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

				itemRenderer: (data) => {return render_blog(data);},
				statsRowRenderer: (item, id) => {return render_stat(item, id);}
			};

			let t = classes.get('DataDis');
			ui_load_instance = new t(d_config);

			// get_blogs();
		}

		function render_blog(data) {
			// return mekStandin('working on it');
			let codebadge = data.xtracode == null || data.xtracode == '' ?
				`` : 
				`<span class="badge-code mt-1 d-inline-block"><i class="fas fa-code mr-1"></i>custom JS</span>`
			;
			let outht = `
				<div class="blog-card" data-recid="${data.id}" onclick="blog_click(this,event)">
					<div class="blog-card-img-wrap w3-hide">
						<div class="blog-card-img-placeholder"><i class="${data.icon}"></i></div>
					</div>
					<div class="blog-card-body">
						<div class="blog-card-title">${data.title}</div>
						<div class="blog-card-text">${data.body}</div>
						<div class="blog-card-meta">
							<div>
								<div class="blog-card-date"><i class="far fa-calendar mr-1"></i>${formatDate1(data.created_at)}</div>
								${codebadge}
							</div>
							<div class="card-actions">
								<button class="mybtn sm outline" title="Edit" data-edit="5CsB1BHbyNP3"><i class="fas fa-pen"></i></button>
								<button class="mybtn sm w3-red" title="Delete" data-del="5CsB1BHbyNP3"><i class="fas fa-trash-alt"></i></button>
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
		}

		callOnLoad.push({act: setup_uimode});
		callOnLoad.push({act: start_stuff});
	</script>
</body>

</html>
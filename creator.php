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
        main{
            flex: 1 1 700px;
            /* border: 1px solid gold; */
            padding: 24px;
        }

        .adv-toggle{
            width: 100%;
            border-radius: 8px;
        }
        .adv-toggle:not(.collapsed) [data-subrole="myicon"]{
            rotate: 180deg;
        }
        .code-area{
            background-color: #111;
            color: var(--seccolor);
            font-weight: 900;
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
                <div class="spacy-sm" data-role="app_stats">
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
                <div class="blogs_holder" data-role="blogs_lister"></div>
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
                $("#addEditBlogModal").modal('hide');
                refreshData_2();
            }

            send_it();
        }

        window['start_stuff'] = () => {
            let path = './cnt/blog/get_all';
            let fdata = {};

            const get_blogs = () => {
                window[fetch_bypass_fyls](path,fdata,'POST',true,true).then(r => {
                    responseHandler(r,my_afterfx,r);
                });
            }

            const my_afterfx = () => {};

            get_blogs();
        }

        callOnLoad.push({act: setup_uimode});
        callOnLoad.push({act: start_stuff});
    </script>
</body>

</html>
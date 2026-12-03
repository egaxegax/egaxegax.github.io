<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Заметки, ссылки, подборки видеороликов, статей, постов на самые разные темы">
<meta name="keywords" content="статьи, тексты, заметки, новости, ролики">
<meta name="author" content="egax@ya.ru">
<meta name="robots" content="all">
<meta name="yandex-verification" content="bf07f0af8e739c66">
<meta name="google-site-verification" content="eWwGSnvveM7GniusD-nYN2KXBDPtXBHmhKRezn_TBg8">
<title>Заметки - Добавить пост / Сайт egax</title>
<link rel="icon" href="static/img/icon.svg" type="image/svg+xml">
<link rel="stylesheet" href="static/css/main.css?261129">
<link rel="stylesheet" href="static/css/posts.css?261117">
<script src="static/js/template.js?261017"></script>
<script src="static/js/metrics.js?261121"></script>
</head>
<body onload="document.querySelector('.active').scrollIntoView()">
<div id="header" class="scroll nowrap tcenter smaller">
<a title="Заметки и посты" href="index.html"><em>ЗАМЕТКИ</em></a>
<a title="Книги для чтения" href="books.html"><em>КНИГИ</em></a>
<a title="Аккорды, песни, стихи" href="songs.html"><em>АККОРДЫ</em></a>
<a title="Фотки и картинки" href="foto.html"><em>ФОТКИ</em></a>
<a title="Мои карты" href="/dbcartajs"><em>КАРТЫ</em></a>
<a title="Тема (День/Ночь)" href="" onclick="chStyle('posts')">&nbsp;&#9775;</a>
</div>
<div class="mh_hd"></div>
<div id="root">
<div id="page_header">
<div class="table">
<div class="tcell vmid"><h1>Добавить новый пост</h1></div>
</div>
</div>
<div id="page_content">
<div class="wrap">
<div class="msgtext inlbl">
<form id="form" action="post.php" method="post" class="mw_f" enctype="multipart/form-data" onsubmit="return submitForm(this);">
<label for="ch" class="inlbl" style="width:100px;margin:0 0 10px 0">Раздел: </label><select id="ch" name="ch"><option value="posts">ЗАМЕТКИ</option><option value="songs">АККОРДЫ</option></select><br>
<label for="roots" class="inlbl" style="width:100px;margin:0 0 10px 0">Тема: </label><select id="roots" name="roots"></select><br>
<label for="subj" class="inlbl" style="width:100px;margin:0 0 10px 0">Подтема: </label><select id="subj" name="subj"></select><br>
<label for="name" class="inlbl" style="width:100px;margin:0 0 10px 0">Имя: </label><input type="text" id="name" name="name" size=20 style="text-align:left; width:250px" placeholder="Имя" required><br>
<textarea id="content" name="content" rows="10" style="width:100%" placeholder="Текст поста" required></textarea><br>
<!-- Простая капча -->
<?php
$a = rand(1, 9);
$b = rand(1, 9);
$_SESSION['captcha'] = $a + $b;
?>
<div class="inlbl table">
<span class="tcell tleft" style="width:200px"><label class="inlbl" style="width:100px;margin:10px 0 10px 0">Число <?= $a ?>+<?= $b ?>=</label><input type="number" name="captcha"></span>
<span class="tcell tleft"><button type="submit">Добавить</button></span>
<span class="tcell tright"><button onclick="window.location.reload()">Обновить</button></span>
</div>
</form>
</div>
</div>
<div id="status" class="tcell vmid"></div>
</div>
<div id="page_footer"></div>
<div id="footer" class="tcenter">
<p class="gray">Все тексты, представленные на сайте, взяты из свободных источников или являются авторским творчеством</p>
<p><a class="hspaced" title="Исходный код" href="//github.com/egaxegax/egaxegax.github.io">Проект</a><a class="hspaced" title="Поддержать проект" href="//dzen.ru/egax.ru?donate=true">Поддержать</a>&ensp;&copy;&ensp;</p>
<span id="metrics"></span>
<span id="metrics1"></span>
</div>
</div>
<script>
  xhr({url: urlParams()['ch']+'/index.js?'+(+new Date())}, function(s){
    eval(s);
    window.PAGE = {};
    PAGE.posts = TITLES.filter(function(tit){ return (tit[2] != 'about'); });
    for(var p in urlParams()){
      var pp = p.split('/');
      if(pp.length>1){ // ?subj/title
        if((PAGE.posts = PAGE.posts.filter(function(tit){ return (tr(SUBJ[tit[0]][0]) == decodeURI(pp[0])) && (tr(tit[2])==decodeURI(pp[1])); })).length){
          fetchPart({url: urlParams()['ch']+'/'+ROOTS[PAGE.posts[0][4]][0]+'/'+'README.md', offset: PAGE.posts[0][1][0]+7, length: PAGE.posts[0][1][1]-8}, function(r,p,st){
            if(st == 200 || st == 206) { // skip err
              document.getElementById('ch').value = urlParams()['ch'];
              document.getElementById('roots').value = ROOTS[PAGE.posts[0][4]][0];
              document.getElementById('roots').onchange();
              document.getElementById('subj').value = SUBJ[PAGE.posts[0][0]][0];
              document.getElementById('name').value = PAGE.posts[0][2]+'.md';
              document.getElementById('content').value = r;
            }
          });
        }
      }
    }
    for(var alb in ROOTS){ document.getElementById('roots').innerHTML += '<option class="'+alb+'" value="'+ROOTS[alb][0]+'">'+ROOTS[alb][0]+' ['+(TITLES.filter(function(f){ return (f[4] == alb); })).length+']</option>'; }
    document.getElementById('roots').onchange = function(){ 
      var ci = this.options[this.selectedIndex].className;
      document.getElementById('subj').innerHTML = '';
      SUBJ.map(function(subj,ii){
        if (subj[3] == ci) {
          document.getElementById('subj').innerHTML += '<option value="'+subj[0]+'">'+subj[0]+' ['+(TITLES.filter(function(f){ return (f[0] == ii); })).length+']</option>'; }
        }
      );
    };
    document.getElementById('roots').onchange();
  });
  function submitForm(frm){
    document.getElementById('status').innerHTML = 'Отправка формы...';
    var xhr = new XMLHttpRequest();
    xhr.onload = function(){ document.getElementById('status').innerHTML = xhr.responseText; }
    xhr.open(frm.method, frm.getAttribute("action"));
    xhr.send(new FormData(frm));
    return false;
  }
</script>
</body>
</html>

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
<link rel="stylesheet" href="static/css/main.css?261206">
<link rel="stylesheet" href="static/css/posts.css?261117">
<script src="static/js/template.js?261206"></script>
<script src="static/js/metrics.js?261121"></script>
</head>
<body onload="document.querySelector('.active').scrollIntoView()">
<div id="header" class="scroll nowrap tcenter smaller">
<a title="Заметки и посты" href="index.html" class="active"><em>ЗАМЕТКИ</em></a>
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
<div class="tcell vmid"><h1 id="pheader">Добавить новый пост</h1></div>
</div>
</div>
<div id="page_content">
<div class="wrap">
<div class="msgtext inlbl">
<form id="form" action="post.php" method="post" class="mw_f" enctype="multipart/form-data" onsubmit="return doSubmit(this);">
<input type="hidden" id="ch" name="ch">
<input type="hidden" id="checkbot" name="checkbot">
<label for="roots" class="inlbl" style="width:100px;margin:0 0 10px 0">Тема: </label><select id="roots" name="roots"></select><br>
<label for="subj" class="inlbl" style="width:100px;margin:0 0 10px 0">Подтема: </label><select id="subj" name="subj"></select><br>
<label for="name" class="inlbl" style="width:100px;margin:0 0 10px 0">Название: </label><input type="text" id="titl" name="titl" size=10 style="text-align:left; width:280px" placeholder="Название" required><br>
<div id="textcont"></div>
<?php // Простая капча
$a = rand(1, 9);
$b = rand(1, 9);
$_SESSION['captcha'] = $a + $b;
?>
<div class="inlbl table">
<label class="inlbl" style="width:100px;margin:10px 0 10px 0">Число <?= $a ?>+<?= $b ?>=</label><input type="number" name="captcha">&nbsp;
<button type="submit">Добавить</button>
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
  function doForm(u) {
    xhr({url: u.ch+'/index.js?'+(+new Date())}, function(s){
      eval(s);
      window.PAGE = {};
      PAGE.posts = TITLES.filter(function(tit){ return (tit[2] != 'about'); });
      for(var alb in ROOTS){ E('roots').innerHTML += '<option class="'+alb+'" value="'+ROOTS[alb][0]+'">'+ROOTS[alb][0]+' ['+(TITLES.filter(function(f){ return (f[4] == alb); })).length+']</option>'; }
      for(var p in urlParams()){
        var pp = p.split('/');
        if(pp.length>1){ // ?subj/title
          if((PAGE.posts = PAGE.posts.filter(function(tit){ return (tr(SUBJ[tit[0]][0]) == decodeURI(pp[0])) && (tr(tit[2])==decodeURI(pp[1])); })).length){
            if (u.addcomment) {
              E('pheader').innerHTML = 'Написать комментарий';
              E('textcont').innerHTML = 
            '<input type="hidden" id="addcomment" name="addcomment" value="1">'+
            '<label for="name" class="inlbl" style="width:100px;margin:0 0 10px 0">Имя: </label><input type="text" id="name" name="name" size=10 style="text-align:left; width:280px" placeholder="Никнейм" required><br>'+
            '<textarea id="content" name="content" rows="5" style="width:100%" placeholder="Ваш текст комментария" required></textarea><br>';
              E('content').value = '<!--'+((new Date()).toISOString().slice(0, 19).replace('T', ' '))+'-->\n';
            } else {
              fetchPart({url: u.ch+'/'+ROOTS[PAGE.posts[0][4]][0]+'/'+'README.md', offset: PAGE.posts[0][1][0]+7, length: PAGE.posts[0][1][1]-8}, function(r,p,st){
                if(st == 200 || st == 206) { // skip err
                  E('textcont').innerHTML = 
                '<textarea id="content" name="content" rows="20" style="width:100%" placeholder="Текст поста" required></textarea><br>';
                  E('content').value = r;
                }
              });
            }
            E('ch').value = (u.ch);
            E('roots').value = ROOTS[PAGE.posts[0][4]][0];
            E('roots').onchange();
            E('subj').value = SUBJ[PAGE.posts[0][0]][0];
            E('titl').value = PAGE.posts[0][2];
          }
        }
      }
    });
  };
  function doSubmit(frm) {
    E('status').innerHTML = 'Отправка формы...';
    var xhr = new XMLHttpRequest();
    xhr.onload = function(){ E('status').innerHTML = xhr.responseText; }
    xhr.open(frm.method, frm.getAttribute("action"));
    var fd = new FormData(frm);
    if(fd.get('checkbot') == ''){
      xhr.send(fd);
    } else {
      E('status').innerHTML = 'Нет отправки.  Вы бот!';
    }
    return false;
  }
  E('roots').onchange = function(){
    E('subj').innerHTML = '';
    SUBJ.map(function(subj,ii){
      if (subj[3] == E('roots').options[E('roots').selectedIndex].className) {
        E('subj').innerHTML += '<option value="'+subj[0]+'">'+subj[0]+' ['+(TITLES.filter(function(f){ return (f[0] == ii); })).length+']</option>'; }
      }
    );
  };

  doForm(urlParams());

</script>
</body>
</html>

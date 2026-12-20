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
<script src="static/js/template.js?261206"></script>
<style>.rounded { border-radius:50%; }</style>
</head>
<body>
<div id="root">
<div id="page_content"></div>
<div id="page_status" style="font-size:small"></div>
</div>
<?php // Простая капча
$a = rand(1, 9);
$b = rand(1, 9);
$_SESSION['captcha'] = $a + $b;
?>
<script>
  function doForm(u) {
    xhr({url: u.ch+'/index.js?'+(+new Date())}, function(s){
      eval(s);
      window.PAGE = {};
      E('page_content').innerHTML = '';
      for(var p in urlParams()){
        var pp = p.split('/');
        if(pp.length>1){ // ?subj/title
          if((PAGE.posts = TITLES.filter(function(tit){ return (tr(SUBJ[tit[0]][0]) == decodeURI(pp[0])) && (tr(tit[2])==decodeURI(pp[1])); })).length){
            E('page_content').innerHTML = 
          '<div class="wrap">'+
          '<div class="msgtext inlbl">'+
          '<form id="form" action="post.php" method="post" class="mw_f" enctype="multipart/form-data" onsubmit="return doSubmit(this);">'+
          '<input type="hidden" id="ch" name="ch">'+
          '<input type="hidden" id="checkbot" name="checkbot">'+
          '<input type="hidden" id="roots" name="roots">'+
          '<input type="hidden" id="subj" name="subj">'+
          '<input type="hidden" id="titl" name="titl">'+
          '<input type="hidden" id="addcomment" name="addcomment" value="1">'+
          '<input type="text" id="name" name="name" size=10 maxlength="20" style="text-align:left; width:100px" placeholder="Никнейм" required> '+
          '<textarea id="content" name="content" rows="5" style="width:90%" placeholder="Ваш текст комментария" required></textarea><br>'+
          '<input type="text" style="text-align:left; width:100px" name="captcha" placeholder="Число <?= $a ?>+<?= $b ?>= " required>&nbsp;'+
          '<button id="bsubmit" type="submit">Добавить</button>&ensp;'+
          '<button onclick="window.location.reload()">'+addIRefresh()+'</button>'+
          '</form>'+
          '</div>'+
          '</div>';
            E('ch').value = (u.ch);
            E('roots').value = ROOTS[PAGE.posts[0][4]][0];
            E('subj').value = SUBJ[PAGE.posts[0][0]][0];
            E('titl').value = PAGE.posts[0][2];
          }
        }
      }
    });
  };
  function doSubmit(frm) {
    console.log('Отправка формы...');
    E('bsubmit').disabled = true;
    var xhr = new XMLHttpRequest();
    xhr.onload = function(){ alert(xhr.responseText.slice(0,xhr.responseText.indexOf('Skipped'))); window.top.location.reload(); }
    xhr.open(frm.method, frm.getAttribute("action"));
    var fd = new FormData(frm);
    if(fd.get('checkbot') == ''){
      xhr.send(fd);
    } else {
      alert('Нет отправки. Вы бот!');
    }
    return false;
  }

  E('page_content').innerHTML = '<div>'+addLoader(1)+'</div>';
  doForm(urlParams());

</script>
</body>
</html>

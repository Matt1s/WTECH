<footer>
    <div class="row">
              <div class="col-xs-12 col-sm-6 col-lg-3">
                <img src="../images/logo.png" alt="logo" class="img-fluid" />
              </div>
              <div class="col-xs-12 col-sm-6 col-lg-3">
              <h4>PRE MUŽOV</h4>
                <ul>
                    @foreach($categoryMan as $category)
                        <li><a href="/category/{{$category['id']}}">{{ $category['name'] }}</a></li>
                    @endforeach
                </ul>
              </div>
              <div class="col-xs-12 col-sm-6 col-lg-3">
              <h4>PRE ŽENY</h4>
                <ul>
                    @foreach($categoryWoman as $category)
                        <li><a href="/category/{{$category['id']}}">{{ $category['name'] }}</a></li>
                    @endforeach
                </ul>
              </div>
              <div class="col-xs-12 col-sm-6 col-lg-3">
                <h4>INFORMÁCIE</h4>
                <ul>
                  <li><a href="#">O nás</a></li>
                  <li><a href="#">Kontakt</a></li>
                  <li><a href="#">Doprava a platba</a></li>
                  <li><a href="#">Obchodné podmienky</a></li>
                  <li><a href="#">Reklamačný poriadok</a></li>
                </ul>
              </div>
            </div>
    </footer>
</body>
</html>
<div class="left-sidebar">
						<h2>Danh mục sản phẩm</h2>
                        <div class="panel-group category-products" aria-label="Danh mục sản phẩm">
                            @forelse ($visibleCategories as $item)
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <a href="{{ route('category.show', $item->slug_category_product) }}"
                                                @if (request()->routeIs('category.show') && request()->route('slug') === $item->slug_category_product) aria-current="page" @endif>
                                                {{ $item->category_name }}
                                            </a>
                                        </h4>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted">Chưa có danh mục hiển thị.</p>
                            @endforelse
                        </div>
					
						<div class="brands_products">
                            <h2>Thương hiệu sản phẩm</h2>
                            <div class="brands-name">
                                @if ($visibleBrands->isEmpty())
                                    <p class="text-muted">Chưa có thương hiệu hiển thị.</p>
                                @else
                                    <ul class="nav nav-pills nav-stacked">
                                        @foreach ($visibleBrands as $item)
                                            <li>
                                                <a href="{{ route('brand.show', $item->brand_slug) }}"
                                                    @if (request()->routeIs('brand.show') && request()->route('slug') === $item->brand_slug) aria-current="page" @endif>
                                                    {{ $item->brand_name }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
						
						<div class="price-range"><!--price-range-->
							<h2>Price Range</h2>
							<div class="well text-center">
								 <input type="text" class="span2" value="" data-slider-min="0" data-slider-max="600" data-slider-step="5" data-slider-value="[250,450]" id="sl2" ><br />
								 <b class="pull-left">$ 0</b> <b class="pull-right">$ 600</b>
							</div>
						</div><!--/price-range-->
						
						<div class="shipping text-center"><!--shipping-->
							<img src="{{ asset('frontend/images/home/shipping.jpg') }}" alt="" />
						</div><!--/shipping-->
					
					</div>

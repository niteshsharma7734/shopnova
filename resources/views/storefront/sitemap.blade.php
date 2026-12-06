{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ url('/') }}</loc></url>
    <url><loc>{{ route('shop') }}</loc></url>
    <url><loc>{{ route('categories.index') }}</loc></url>
    @foreach($categories as $category)
        <url><loc>{{ route('category.show', $category->slug) }}</loc><lastmod>{{ $category->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
    @foreach($products as $product)
        <url><loc>{{ route('product.show', $product->slug) }}</loc><lastmod>{{ $product->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
    @foreach($blogs as $blog)
        <url><loc>{{ route('blog.show', $blog->slug) }}</loc><lastmod>{{ $blog->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
</urlset>

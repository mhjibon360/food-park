<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $image
 * @property string $title
 * @property string $details
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advertisement newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advertisement newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advertisement query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advertisement whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advertisement whereDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advertisement whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advertisement whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advertisement whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advertisement whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advertisement whereUpdatedAt($value)
 */
	class Advertisement extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $bg_image
 * @property string $image
 * @property string|null $offer
 * @property string|null $heading
 * @property string|null $title
 * @property string|null $details
 * @property string|null $url
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Banner newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Banner newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Banner query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Banner whereBgImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Banner whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Banner whereDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Banner whereHeading($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Banner whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Banner whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Banner whereOffer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Banner whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Banner whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Banner whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Banner whereUrl($value)
 */
	class Banner extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $name
 * @property string|null $slug
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\BlogPost> $blogpost
 * @property-read int|null $blogpost_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogCategory findSimilarSlugs(string $attribute, array $config, string $slug)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogCategory whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogCategory whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogCategory whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogCategory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogCategory withUniqueSlugConstraints(\Illuminate\Database\Eloquent\Model $model, string $attribute, array $config, string $slug)
 */
	class BlogCategory extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $user_id
 * @property int|null $blog_id
 * @property string|null $message
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogComment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogComment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogComment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogComment whereBlogId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogComment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogComment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogComment whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogComment whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogComment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogComment whereUserId($value)
 */
	class BlogComment extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $user_id
 * @property int|null $category_id
 * @property string $title
 * @property string|null $slug
 * @property string|null $details
 * @property string|null $thumbnail
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\BlogCategory|null $category
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\BlogTag> $tags
 * @property-read int|null $tags_count
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \CyrildeWit\EloquentViewable\View> $views
 * @property-read int|null $views_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost findSimilarSlugs(string $attribute, array $config, string $slug)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost orderByUniqueViews(string $direction = 'desc', $period = null, ?string $collection = null, string $as = 'unique_views_count')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost orderByViews(string $direction = 'desc', ?\CyrildeWit\EloquentViewable\Support\Period $period = null, ?string $collection = null, bool $unique = false, string $as = 'views_count')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost whereDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost whereThumbnail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost withUniqueSlugConstraints(\Illuminate\Database\Eloquent\Model $model, string $attribute, array $config, string $slug)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogPost withViewsCount(?\CyrildeWit\EloquentViewable\Support\Period $period = null, ?string $collection = null, bool $unique = false, string $as = 'views_count')
 */
	class BlogPost extends \Eloquent implements \CyrildeWit\EloquentViewable\Contracts\Viewable {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $name
 * @property string|null $slug
 * @property int $popular_tag
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogTag findSimilarSlugs(string $attribute, array $config, string $slug)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogTag newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogTag newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogTag query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogTag whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogTag whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogTag whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogTag wherePopularTag($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogTag whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogTag whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogTag whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlogTag withUniqueSlugConstraints(\Illuminate\Database\Eloquent\Model $model, string $attribute, array $config, string $slug)
 */
	class BlogTag extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $name
 * @property string|null $slug
 * @property string $show_at_tab
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category findSimilarSlugs(string $attribute, array $config, string $slug)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereShowAtTab($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category withUniqueSlugConstraints(\Illuminate\Database\Eloquent\Model $model, string $attribute, array $config, string $slug)
 */
	class Category extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $image
 * @property string $name
 * @property string $designation
 * @property string $facebook
 * @property string $instagram
 * @property string $twitter
 * @property string $behance
 * @property int $show_at_home
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chef newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chef newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chef query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chef whereBehance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chef whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chef whereDesignation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chef whereFacebook($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chef whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chef whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chef whereInstagram($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chef whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chef whereShowAtHome($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chef whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chef whereTwitter($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chef whereUpdatedAt($value)
 */
	class Chef extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $icon
 * @property string $title
 * @property string $details
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chooseus newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chooseus newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chooseus query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chooseus whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chooseus whereDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chooseus whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chooseus whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chooseus whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chooseus whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Chooseus whereUpdatedAt($value)
 */
	class Chooseus extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $icon
 * @property string $title
 * @property string|null $info_1
 * @property string|null $info_2
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactInfo newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactInfo newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactInfo query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactInfo whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactInfo whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactInfo whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactInfo whereInfo1($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactInfo whereInfo2($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactInfo whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactInfo whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactInfo whereUpdatedAt($value)
 */
	class ContactInfo extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $uesr_id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $subject
 * @property string $message
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactMessage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactMessage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactMessage query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactMessage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactMessage whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactMessage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactMessage whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactMessage whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactMessage wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactMessage whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactMessage whereSubject($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactMessage whereUesrId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactMessage whereUpdatedAt($value)
 */
	class ContactMessage extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $icon
 * @property string $number
 * @property string $title
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Counter newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Counter newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Counter query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Counter whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Counter whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Counter whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Counter whereNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Counter whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Counter whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Counter whereUpdatedAt($value)
 */
	class Counter extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $code
 * @property int $quantity
 * @property int $min_purchase_amount
 * @property string $expire_date
 * @property string $discount_type
 * @property float $discount
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coupon newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coupon newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coupon query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coupon whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coupon whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coupon whereDiscount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coupon whereDiscountType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coupon whereExpireDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coupon whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coupon whereMinPurchaseAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coupon whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coupon whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coupon whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Coupon whereUpdatedAt($value)
 */
	class Coupon extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $sender_id
 * @property int|null $receiver_id
 * @property string|null $message
 * @property string|null $attach_file
 * @property int $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $receiver
 * @property-read \App\Models\User|null $sender
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LiveChat newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LiveChat newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LiveChat query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LiveChat whereAttachFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LiveChat whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LiveChat whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LiveChat whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LiveChat whereReceiverId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LiveChat whereSenderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LiveChat whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LiveChat whereUpdatedAt($value)
 */
	class LiveChat extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $product_id
 * @property string|null $photo_name
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Product|null $product
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MultiImage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MultiImage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MultiImage query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MultiImage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MultiImage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MultiImage wherePhotoName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MultiImage whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MultiImage whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MultiImage whereUpdatedAt($value)
 */
	class MultiImage extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $user_id
 * @property string|null $invoice_id
 * @property string|null $message
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereUserId($value)
 */
	class Notification extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $product_id
 * @property string|null $name
 * @property string|null $price
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Product|null $product
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Option newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Option newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Option query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Option whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Option whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Option whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Option wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Option whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Option whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Option whereUpdatedAt($value)
 */
	class Option extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $division_id
 * @property int $district_id
 * @property int $state_id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property int|null $post_code
 * @property string|null $address
 * @property string|null $notes
 * @property string $payment_type
 * @property string|null $payment_method
 * @property string|null $transaction_id
 * @property string $currency
 * @property float $amount
 * @property string|null $order_number
 * @property string $invoice_no
 * @property string $order_date
 * @property string $order_month
 * @property string $order_year
 * @property string|null $confirmed_date
 * @property string|null $processing_date
 * @property string|null $picked_date
 * @property string|null $shipped_date
 * @property string|null $delivered_date
 * @property string|null $cancel_date
 * @property string|null $return_date
 * @property string|null $return_reason
 * @property string|null $coupon_info
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OrderDetails> $orderdetails
 * @property-read int|null $orderdetails_count
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereCancelDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereConfirmedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereCouponInfo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereDeliveredDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereDistrictId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereDivisionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereInvoiceNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereOrderDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereOrderMonth($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereOrderNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereOrderYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order wherePaymentMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order wherePaymentType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order wherePickedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order wherePostCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereProcessingDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereReturnDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereReturnReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereShippedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereUserId($value)
 */
	class Order extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $order_id
 * @property int $product_id
 * @property string|null $size
 * @property string|null $options
 * @property string $qty
 * @property float $price
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Product|null $products
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderDetails newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderDetails newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderDetails query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderDetails whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderDetails whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderDetails whereOptions($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderDetails whereOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderDetails wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderDetails whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderDetails whereQty($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderDetails whereSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderDetails whereUpdatedAt($value)
 */
	class OrderDetails extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $icon
 * @property string $title
 * @property string $heading
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Platform newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Platform newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Platform query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Platform whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Platform whereHeading($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Platform whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Platform whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Platform whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Platform whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Platform whereUpdatedAt($value)
 */
	class Platform extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $user_id
 * @property int|null $chef_id
 * @property int|null $category_id
 * @property string $title
 * @property string|null $slug
 * @property string|null $thumbnail
 * @property string $price
 * @property string|null $offer_price
 * @property string|null $short_details
 * @property int|null $quantity
 * @property string|null $long_details
 * @property string $daily_offer
 * @property string $food_menu
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Category|null $category
 * @property-read \App\Models\Chef|null $chef
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MultiImage> $gallery
 * @property-read int|null $gallery_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Option> $option
 * @property-read int|null $option_count
 * @property-read \App\Models\Review|null $review
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Size> $size
 * @property-read int|null $size_count
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product findSimilarSlugs(string $attribute, array $config, string $slug)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereChefId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereDailyOffer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereFoodMenu($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereLongDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereOfferPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereShortDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereThumbnail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product withUniqueSlugConstraints(\Illuminate\Database\Eloquent\Model $model, string $attribute, array $config, string $slug)
 */
	class Product extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $phone
 * @property string $date
 * @property string $time
 * @property string $count_of_members
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereCountOfMembers($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reservation whereUserId($value)
 */
	class Reservation extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int|null $product_id
 * @property string $rating
 * @property string $message
 * @property string $show_at_frontend
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Product|null $product
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereRating($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereShowAtFrontend($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereUserId($value)
 */
	class Review extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $key
 * @property string|null $value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SectionCapton newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SectionCapton newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SectionCapton query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SectionCapton whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SectionCapton whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SectionCapton whereKey($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SectionCapton whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SectionCapton whereValue($value)
 */
	class SectionCapton extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $key
 * @property string|null $value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting whereKey($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Setting whereValue($value)
 */
	class Setting extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $product_id
 * @property string|null $name
 * @property string|null $price
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Product|null $product
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Size newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Size newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Size query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Size whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Size whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Size whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Size wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Size whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Size whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Size whereUpdatedAt($value)
 */
	class Size extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $user_id
 * @property string|null $email
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscirbe newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscirbe newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscirbe query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscirbe whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscirbe whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscirbe whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscirbe whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscirbe whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscirbe whereUserId($value)
 */
	class Subscirbe extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $image
 * @property string $name
 * @property string $designation
 * @property string $details
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Testimonial newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Testimonial newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Testimonial query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Testimonial whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Testimonial whereDesignation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Testimonial whereDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Testimonial whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Testimonial whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Testimonial whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Testimonial whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Testimonial whereUpdatedAt($value)
 */
	class Testimonial extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property string|null $username
 * @property string|null $designation
 * @property string|null $address
 * @property string|null $phone
 * @property string|null $photo
 * @property string|null $last_login
 * @property string $role
 * @property string $status
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\LiveChat> $chat
 * @property-read int|null $chat_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDesignation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLastLogin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUsername($value)
 */
	class User extends \Eloquent implements \Illuminate\Contracts\Auth\MustVerifyEmail {}
}


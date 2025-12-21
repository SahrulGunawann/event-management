<?php


namespace Google\Service\Blogger;

class BlogUserInfo extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "blogUserInfo" => "blog_user_info",
  ];
  protected $blogType = Blog::class;
  protected $blogDataType = '';
  protected $blogUserInfoType = BlogPerUserInfo::class;
  protected $blogUserInfoDataType = '';
  
  public $kind;

  
  public function setBlog(Blog $blog)
  {
    $this->blog = $blog;
  }
  
  public function getBlog()
  {
    return $this->blog;
  }
  
  public function setBlogUserInfo(BlogPerUserInfo $blogUserInfo)
  {
    $this->blogUserInfo = $blogUserInfo;
  }
  
  public function getBlogUserInfo()
  {
    return $this->blogUserInfo;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(BlogUserInfo::class, 'Google_Service_Blogger_BlogUserInfo');

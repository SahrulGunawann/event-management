<?php


namespace Google\Service\Blogger;

class PostUserInfo extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "postUserInfo" => "post_user_info",
  ];
  
  public $kind;
  protected $postType = Post::class;
  protected $postDataType = '';
  protected $postUserInfoType = PostPerUserInfo::class;
  protected $postUserInfoDataType = '';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPost(Post $post)
  {
    $this->post = $post;
  }
  
  public function getPost()
  {
    return $this->post;
  }
  
  public function setPostUserInfo(PostPerUserInfo $postUserInfo)
  {
    $this->postUserInfo = $postUserInfo;
  }
  
  public function getPostUserInfo()
  {
    return $this->postUserInfo;
  }
}


class_alias(PostUserInfo::class, 'Google_Service_Blogger_PostUserInfo');

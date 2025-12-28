<?php


namespace Google\Service\CloudSearch;

class PostiniUserProto extends \Google\Model
{
  
  public $postiniUserId;

  
  public function setPostiniUserId($postiniUserId)
  {
    $this->postiniUserId = $postiniUserId;
  }
  
  public function getPostiniUserId()
  {
    return $this->postiniUserId;
  }
}


class_alias(PostiniUserProto::class, 'Google_Service_CloudSearch_PostiniUserProto');

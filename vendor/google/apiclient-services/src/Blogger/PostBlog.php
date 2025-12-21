<?php


namespace Google\Service\Blogger;

class PostBlog extends \Google\Model
{
  
  public $id;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(PostBlog::class, 'Google_Service_Blogger_PostBlog');

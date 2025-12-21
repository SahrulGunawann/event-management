<?php


namespace Google\Service\Blogger;

class CommentBlog extends \Google\Model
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


class_alias(CommentBlog::class, 'Google_Service_Blogger_CommentBlog');

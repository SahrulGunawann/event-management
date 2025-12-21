<?php


namespace Google\Service\Blogger;

class CommentPost extends \Google\Model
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


class_alias(CommentPost::class, 'Google_Service_Blogger_CommentPost');

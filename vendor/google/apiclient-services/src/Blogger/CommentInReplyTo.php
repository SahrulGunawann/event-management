<?php


namespace Google\Service\Blogger;

class CommentInReplyTo extends \Google\Model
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


class_alias(CommentInReplyTo::class, 'Google_Service_Blogger_CommentInReplyTo');

<?php


namespace Google\Service\Walletobjects;

class Review extends \Google\Model
{
  
  public $comments;

  
  public function setComments($comments)
  {
    $this->comments = $comments;
  }
  
  public function getComments()
  {
    return $this->comments;
  }
}


class_alias(Review::class, 'Google_Service_Walletobjects_Review');

<?php


namespace Google\Service\Books;

class ReviewAuthor extends \Google\Model
{
  
  public $displayName;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(ReviewAuthor::class, 'Google_Service_Books_ReviewAuthor');

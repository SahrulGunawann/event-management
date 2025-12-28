<?php


namespace Google\Service\MyBusinessQA;

class Author extends \Google\Model
{
  
  public const TYPE_AUTHOR_TYPE_UNSPECIFIED = 'AUTHOR_TYPE_UNSPECIFIED';
  
  public const TYPE_REGULAR_USER = 'REGULAR_USER';
  
  public const TYPE_LOCAL_GUIDE = 'LOCAL_GUIDE';
  
  public const TYPE_MERCHANT = 'MERCHANT';
  
  public $displayName;
  
  public $profilePhotoUri;
  
  public $type;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setProfilePhotoUri($profilePhotoUri)
  {
    $this->profilePhotoUri = $profilePhotoUri;
  }
  
  public function getProfilePhotoUri()
  {
    return $this->profilePhotoUri;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Author::class, 'Google_Service_MyBusinessQA_Author');

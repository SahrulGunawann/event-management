<?php


namespace Google\Service\FirebaseAppHosting;

class SourceUserMetadata extends \Google\Model
{
  
  public $displayName;
  
  public $email;
  
  public $imageUri;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
}


class_alias(SourceUserMetadata::class, 'Google_Service_FirebaseAppHosting_SourceUserMetadata');

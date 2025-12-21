<?php


namespace Google\Service\FirebaseCloudMessaging;

class Notification extends \Google\Model
{
  
  public $body;
  
  public $image;
  
  public $title;

  
  public function setBody($body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(Notification::class, 'Google_Service_FirebaseCloudMessaging_Notification');

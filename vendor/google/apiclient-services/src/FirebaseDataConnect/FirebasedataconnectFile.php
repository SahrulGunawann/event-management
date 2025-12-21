<?php


namespace Google\Service\FirebaseDataConnect;

class FirebasedataconnectFile extends \Google\Model
{
  
  public $content;
  
  public $path;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(FirebasedataconnectFile::class, 'Google_Service_FirebaseDataConnect_FirebasedataconnectFile');

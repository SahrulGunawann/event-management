<?php


namespace Google\Service\FirebaseRules;

class FirebaserulesFile extends \Google\Model
{
  
  public $content;
  
  public $fingerprint;
  
  public $name;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(FirebaserulesFile::class, 'Google_Service_FirebaseRules_FirebaserulesFile');

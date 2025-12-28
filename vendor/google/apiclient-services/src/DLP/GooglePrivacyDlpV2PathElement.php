<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2PathElement extends \Google\Model
{
  
  public $id;
  
  public $kind;
  
  public $name;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(GooglePrivacyDlpV2PathElement::class, 'Google_Service_DLP_GooglePrivacyDlpV2PathElement');

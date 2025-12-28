<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2StoredType extends \Google\Model
{
  
  public $createTime;
  
  public $name;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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


class_alias(GooglePrivacyDlpV2StoredType::class, 'Google_Service_DLP_GooglePrivacyDlpV2StoredType');

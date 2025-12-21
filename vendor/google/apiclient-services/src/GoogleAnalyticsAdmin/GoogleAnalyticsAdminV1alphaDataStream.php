<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaDataStream extends \Google\Model
{
  protected $androidAppStreamDataType = GoogleAnalyticsAdminV1alphaDataStreamAndroidAppStreamData::class;
  protected $androidAppStreamDataDataType = '';
  
  public $createTime;
  
  public $displayName;
  protected $iosAppStreamDataType = GoogleAnalyticsAdminV1alphaDataStreamIosAppStreamData::class;
  protected $iosAppStreamDataDataType = '';
  
  public $name;
  
  public $type;
  
  public $updateTime;
  protected $webStreamDataType = GoogleAnalyticsAdminV1alphaDataStreamWebStreamData::class;
  protected $webStreamDataDataType = '';

  
  public function setAndroidAppStreamData(GoogleAnalyticsAdminV1alphaDataStreamAndroidAppStreamData $androidAppStreamData)
  {
    $this->androidAppStreamData = $androidAppStreamData;
  }
  
  public function getAndroidAppStreamData()
  {
    return $this->androidAppStreamData;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIosAppStreamData(GoogleAnalyticsAdminV1alphaDataStreamIosAppStreamData $iosAppStreamData)
  {
    $this->iosAppStreamData = $iosAppStreamData;
  }
  
  public function getIosAppStreamData()
  {
    return $this->iosAppStreamData;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setWebStreamData(GoogleAnalyticsAdminV1alphaDataStreamWebStreamData $webStreamData)
  {
    $this->webStreamData = $webStreamData;
  }
  
  public function getWebStreamData()
  {
    return $this->webStreamData;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaDataStream::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaDataStream');

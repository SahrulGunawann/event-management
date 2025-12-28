<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1Release extends \Google\Model
{
  
  public $binaryDownloadUri;
  
  public $buildVersion;
  
  public $createTime;
  
  public $displayVersion;
  
  public $expireTime;
  
  public $firebaseConsoleUri;
  
  public $name;
  protected $releaseNotesType = GoogleFirebaseAppdistroV1ReleaseNotes::class;
  protected $releaseNotesDataType = '';
  
  public $testingUri;
  
  public $updateTime;

  
  public function setBinaryDownloadUri($binaryDownloadUri)
  {
    $this->binaryDownloadUri = $binaryDownloadUri;
  }
  
  public function getBinaryDownloadUri()
  {
    return $this->binaryDownloadUri;
  }
  
  public function setBuildVersion($buildVersion)
  {
    $this->buildVersion = $buildVersion;
  }
  
  public function getBuildVersion()
  {
    return $this->buildVersion;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayVersion($displayVersion)
  {
    $this->displayVersion = $displayVersion;
  }
  
  public function getDisplayVersion()
  {
    return $this->displayVersion;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setFirebaseConsoleUri($firebaseConsoleUri)
  {
    $this->firebaseConsoleUri = $firebaseConsoleUri;
  }
  
  public function getFirebaseConsoleUri()
  {
    return $this->firebaseConsoleUri;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReleaseNotes(GoogleFirebaseAppdistroV1ReleaseNotes $releaseNotes)
  {
    $this->releaseNotes = $releaseNotes;
  }
  
  public function getReleaseNotes()
  {
    return $this->releaseNotes;
  }
  
  public function setTestingUri($testingUri)
  {
    $this->testingUri = $testingUri;
  }
  
  public function getTestingUri()
  {
    return $this->testingUri;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleFirebaseAppdistroV1Release::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1Release');

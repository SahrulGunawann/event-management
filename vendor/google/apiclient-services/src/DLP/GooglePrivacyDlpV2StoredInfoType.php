<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2StoredInfoType extends \Google\Collection
{
  protected $collection_key = 'pendingVersions';
  protected $currentVersionType = GooglePrivacyDlpV2StoredInfoTypeVersion::class;
  protected $currentVersionDataType = '';
  
  public $name;
  protected $pendingVersionsType = GooglePrivacyDlpV2StoredInfoTypeVersion::class;
  protected $pendingVersionsDataType = 'array';

  
  public function setCurrentVersion(GooglePrivacyDlpV2StoredInfoTypeVersion $currentVersion)
  {
    $this->currentVersion = $currentVersion;
  }
  
  public function getCurrentVersion()
  {
    return $this->currentVersion;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPendingVersions($pendingVersions)
  {
    $this->pendingVersions = $pendingVersions;
  }
  
  public function getPendingVersions()
  {
    return $this->pendingVersions;
  }
}


class_alias(GooglePrivacyDlpV2StoredInfoType::class, 'Google_Service_DLP_GooglePrivacyDlpV2StoredInfoType');

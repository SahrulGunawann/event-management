<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SharePointSourcesSharePointSource extends \Google\Model
{
  
  public $clientId;
  protected $clientSecretType = GoogleCloudAiplatformV1ApiAuthApiKeyConfig::class;
  protected $clientSecretDataType = '';
  
  public $driveId;
  
  public $driveName;
  
  public $fileId;
  
  public $sharepointFolderId;
  
  public $sharepointFolderPath;
  
  public $sharepointSiteName;
  
  public $tenantId;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setClientSecret(GoogleCloudAiplatformV1ApiAuthApiKeyConfig $clientSecret)
  {
    $this->clientSecret = $clientSecret;
  }
  
  public function getClientSecret()
  {
    return $this->clientSecret;
  }
  
  public function setDriveId($driveId)
  {
    $this->driveId = $driveId;
  }
  
  public function getDriveId()
  {
    return $this->driveId;
  }
  
  public function setDriveName($driveName)
  {
    $this->driveName = $driveName;
  }
  
  public function getDriveName()
  {
    return $this->driveName;
  }
  
  public function setFileId($fileId)
  {
    $this->fileId = $fileId;
  }
  
  public function getFileId()
  {
    return $this->fileId;
  }
  
  public function setSharepointFolderId($sharepointFolderId)
  {
    $this->sharepointFolderId = $sharepointFolderId;
  }
  
  public function getSharepointFolderId()
  {
    return $this->sharepointFolderId;
  }
  
  public function setSharepointFolderPath($sharepointFolderPath)
  {
    $this->sharepointFolderPath = $sharepointFolderPath;
  }
  
  public function getSharepointFolderPath()
  {
    return $this->sharepointFolderPath;
  }
  
  public function setSharepointSiteName($sharepointSiteName)
  {
    $this->sharepointSiteName = $sharepointSiteName;
  }
  
  public function getSharepointSiteName()
  {
    return $this->sharepointSiteName;
  }
  
  public function setTenantId($tenantId)
  {
    $this->tenantId = $tenantId;
  }
  
  public function getTenantId()
  {
    return $this->tenantId;
  }
}


class_alias(GoogleCloudAiplatformV1SharePointSourcesSharePointSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SharePointSourcesSharePointSource');

<?php


namespace Google\Service\VMwareEngine;

class NfsDatastore extends \Google\Model
{
  protected $googleFileServiceType = GoogleFileService::class;
  protected $googleFileServiceDataType = '';
  protected $googleVmwareFileServiceType = GoogleVmwareFileService::class;
  protected $googleVmwareFileServiceDataType = '';
  protected $thirdPartyFileServiceType = ThirdPartyFileService::class;
  protected $thirdPartyFileServiceDataType = '';

  
  public function setGoogleFileService(GoogleFileService $googleFileService)
  {
    $this->googleFileService = $googleFileService;
  }
  
  public function getGoogleFileService()
  {
    return $this->googleFileService;
  }
  
  public function setGoogleVmwareFileService(GoogleVmwareFileService $googleVmwareFileService)
  {
    $this->googleVmwareFileService = $googleVmwareFileService;
  }
  
  public function getGoogleVmwareFileService()
  {
    return $this->googleVmwareFileService;
  }
  
  public function setThirdPartyFileService(ThirdPartyFileService $thirdPartyFileService)
  {
    $this->thirdPartyFileService = $thirdPartyFileService;
  }
  
  public function getThirdPartyFileService()
  {
    return $this->thirdPartyFileService;
  }
}


class_alias(NfsDatastore::class, 'Google_Service_VMwareEngine_NfsDatastore');

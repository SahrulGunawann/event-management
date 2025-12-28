<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2RunJobRequest extends \Google\Model
{
  
  public $etag;
  protected $overridesType = GoogleCloudRunV2Overrides::class;
  protected $overridesDataType = '';
  
  public $validateOnly;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setOverrides(GoogleCloudRunV2Overrides $overrides)
  {
    $this->overrides = $overrides;
  }
  
  public function getOverrides()
  {
    return $this->overrides;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(GoogleCloudRunV2RunJobRequest::class, 'Google_Service_CloudRun_GoogleCloudRunV2RunJobRequest');

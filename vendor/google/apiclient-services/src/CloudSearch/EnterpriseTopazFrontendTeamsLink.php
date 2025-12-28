<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazFrontendTeamsLink extends \Google\Model
{
  
  public $type;
  protected $urlType = SafeUrlProto::class;
  protected $urlDataType = '';

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUrl(SafeUrlProto $url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(EnterpriseTopazFrontendTeamsLink::class, 'Google_Service_CloudSearch_EnterpriseTopazFrontendTeamsLink');

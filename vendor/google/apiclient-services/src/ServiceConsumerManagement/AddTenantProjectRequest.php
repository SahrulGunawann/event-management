<?php


namespace Google\Service\ServiceConsumerManagement;

class AddTenantProjectRequest extends \Google\Model
{
  protected $projectConfigType = TenantProjectConfig::class;
  protected $projectConfigDataType = '';
  
  public $tag;

  
  public function setProjectConfig(TenantProjectConfig $projectConfig)
  {
    $this->projectConfig = $projectConfig;
  }
  
  public function getProjectConfig()
  {
    return $this->projectConfig;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(AddTenantProjectRequest::class, 'Google_Service_ServiceConsumerManagement_AddTenantProjectRequest');

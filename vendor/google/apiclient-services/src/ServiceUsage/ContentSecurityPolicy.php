<?php


namespace Google\Service\ServiceUsage;

class ContentSecurityPolicy extends \Google\Model
{
  protected $mcpContentSecurityType = ContentSecurity::class;
  protected $mcpContentSecurityDataType = '';
  
  public $name;

  
  public function setMcpContentSecurity(ContentSecurity $mcpContentSecurity)
  {
    $this->mcpContentSecurity = $mcpContentSecurity;
  }
  
  public function getMcpContentSecurity()
  {
    return $this->mcpContentSecurity;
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


class_alias(ContentSecurityPolicy::class, 'Google_Service_ServiceUsage_ContentSecurityPolicy');

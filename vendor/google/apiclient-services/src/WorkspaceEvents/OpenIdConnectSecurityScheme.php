<?php


namespace Google\Service\WorkspaceEvents;

class OpenIdConnectSecurityScheme extends \Google\Model
{
  
  public $description;
  
  public $openIdConnectUrl;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setOpenIdConnectUrl($openIdConnectUrl)
  {
    $this->openIdConnectUrl = $openIdConnectUrl;
  }
  
  public function getOpenIdConnectUrl()
  {
    return $this->openIdConnectUrl;
  }
}


class_alias(OpenIdConnectSecurityScheme::class, 'Google_Service_WorkspaceEvents_OpenIdConnectSecurityScheme');

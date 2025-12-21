<?php


namespace Google\Service\WorkspaceEvents;

class OAuth2SecurityScheme extends \Google\Model
{
  
  public $description;
  protected $flowsType = OAuthFlows::class;
  protected $flowsDataType = '';
  
  public $oauth2MetadataUrl;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFlows(OAuthFlows $flows)
  {
    $this->flows = $flows;
  }
  
  public function getFlows()
  {
    return $this->flows;
  }
  
  public function setOauth2MetadataUrl($oauth2MetadataUrl)
  {
    $this->oauth2MetadataUrl = $oauth2MetadataUrl;
  }
  
  public function getOauth2MetadataUrl()
  {
    return $this->oauth2MetadataUrl;
  }
}


class_alias(OAuth2SecurityScheme::class, 'Google_Service_WorkspaceEvents_OAuth2SecurityScheme');

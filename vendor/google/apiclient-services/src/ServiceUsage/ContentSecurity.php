<?php


namespace Google\Service\ServiceUsage;

class ContentSecurity extends \Google\Collection
{
  protected $collection_key = 'contentSecurityProviders';
  protected $contentSecurityProvidersType = ContentSecurityProvider::class;
  protected $contentSecurityProvidersDataType = 'array';

  
  public function setContentSecurityProviders($contentSecurityProviders)
  {
    $this->contentSecurityProviders = $contentSecurityProviders;
  }
  
  public function getContentSecurityProviders()
  {
    return $this->contentSecurityProviders;
  }
}


class_alias(ContentSecurity::class, 'Google_Service_ServiceUsage_ContentSecurity');

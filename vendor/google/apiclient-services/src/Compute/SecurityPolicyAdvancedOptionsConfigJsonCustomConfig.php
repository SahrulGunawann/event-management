<?php


namespace Google\Service\Compute;

class SecurityPolicyAdvancedOptionsConfigJsonCustomConfig extends \Google\Collection
{
  protected $collection_key = 'contentTypes';
  
  public $contentTypes;

  
  public function setContentTypes($contentTypes)
  {
    $this->contentTypes = $contentTypes;
  }
  
  public function getContentTypes()
  {
    return $this->contentTypes;
  }
}


class_alias(SecurityPolicyAdvancedOptionsConfigJsonCustomConfig::class, 'Google_Service_Compute_SecurityPolicyAdvancedOptionsConfigJsonCustomConfig');

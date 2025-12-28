<?php


namespace Google\Service\Bigquery;

class LinkedDatasetMetadata extends \Google\Model
{
  
  public const LINK_STATE_LINK_STATE_UNSPECIFIED = 'LINK_STATE_UNSPECIFIED';
  
  public const LINK_STATE_LINKED = 'LINKED';
  
  public const LINK_STATE_UNLINKED = 'UNLINKED';
  
  public $linkState;

  
  public function setLinkState($linkState)
  {
    $this->linkState = $linkState;
  }
  
  public function getLinkState()
  {
    return $this->linkState;
  }
}


class_alias(LinkedDatasetMetadata::class, 'Google_Service_Bigquery_LinkedDatasetMetadata');

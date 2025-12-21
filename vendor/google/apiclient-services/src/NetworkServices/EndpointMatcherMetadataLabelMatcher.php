<?php


namespace Google\Service\NetworkServices;

class EndpointMatcherMetadataLabelMatcher extends \Google\Collection
{
  
  public const METADATA_LABEL_MATCH_CRITERIA_METADATA_LABEL_MATCH_CRITERIA_UNSPECIFIED = 'METADATA_LABEL_MATCH_CRITERIA_UNSPECIFIED';
  
  public const METADATA_LABEL_MATCH_CRITERIA_MATCH_ANY = 'MATCH_ANY';
  
  public const METADATA_LABEL_MATCH_CRITERIA_MATCH_ALL = 'MATCH_ALL';
  protected $collection_key = 'metadataLabels';
  
  public $metadataLabelMatchCriteria;
  protected $metadataLabelsType = EndpointMatcherMetadataLabelMatcherMetadataLabels::class;
  protected $metadataLabelsDataType = 'array';

  
  public function setMetadataLabelMatchCriteria($metadataLabelMatchCriteria)
  {
    $this->metadataLabelMatchCriteria = $metadataLabelMatchCriteria;
  }
  
  public function getMetadataLabelMatchCriteria()
  {
    return $this->metadataLabelMatchCriteria;
  }
  
  public function setMetadataLabels($metadataLabels)
  {
    $this->metadataLabels = $metadataLabels;
  }
  
  public function getMetadataLabels()
  {
    return $this->metadataLabels;
  }
}


class_alias(EndpointMatcherMetadataLabelMatcher::class, 'Google_Service_NetworkServices_EndpointMatcherMetadataLabelMatcher');

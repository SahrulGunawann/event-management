<?php


namespace Google\Service\NetworkServices;

class EndpointMatcher extends \Google\Model
{
  protected $metadataLabelMatcherType = EndpointMatcherMetadataLabelMatcher::class;
  protected $metadataLabelMatcherDataType = '';

  
  public function setMetadataLabelMatcher(EndpointMatcherMetadataLabelMatcher $metadataLabelMatcher)
  {
    $this->metadataLabelMatcher = $metadataLabelMatcher;
  }
  
  public function getMetadataLabelMatcher()
  {
    return $this->metadataLabelMatcher;
  }
}


class_alias(EndpointMatcher::class, 'Google_Service_NetworkServices_EndpointMatcher');

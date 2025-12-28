<?php


namespace Google\Service\CloudComposer;

class WebServerNetworkAccessControl extends \Google\Collection
{
  protected $collection_key = 'allowedIpRanges';
  protected $allowedIpRangesType = AllowedIpRange::class;
  protected $allowedIpRangesDataType = 'array';

  
  public function setAllowedIpRanges($allowedIpRanges)
  {
    $this->allowedIpRanges = $allowedIpRanges;
  }
  
  public function getAllowedIpRanges()
  {
    return $this->allowedIpRanges;
  }
}


class_alias(WebServerNetworkAccessControl::class, 'Google_Service_CloudComposer_WebServerNetworkAccessControl');

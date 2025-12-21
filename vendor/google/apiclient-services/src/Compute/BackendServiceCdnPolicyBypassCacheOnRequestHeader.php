<?php


namespace Google\Service\Compute;

class BackendServiceCdnPolicyBypassCacheOnRequestHeader extends \Google\Model
{
  
  public $headerName;

  
  public function setHeaderName($headerName)
  {
    $this->headerName = $headerName;
  }
  
  public function getHeaderName()
  {
    return $this->headerName;
  }
}


class_alias(BackendServiceCdnPolicyBypassCacheOnRequestHeader::class, 'Google_Service_Compute_BackendServiceCdnPolicyBypassCacheOnRequestHeader');

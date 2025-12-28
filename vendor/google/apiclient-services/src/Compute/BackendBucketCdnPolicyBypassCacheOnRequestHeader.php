<?php


namespace Google\Service\Compute;

class BackendBucketCdnPolicyBypassCacheOnRequestHeader extends \Google\Model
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


class_alias(BackendBucketCdnPolicyBypassCacheOnRequestHeader::class, 'Google_Service_Compute_BackendBucketCdnPolicyBypassCacheOnRequestHeader');

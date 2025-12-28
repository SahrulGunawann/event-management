<?php


namespace Google\Service\Compute;

class InterconnectAttachmentConfigurationConstraints extends \Google\Collection
{
  
  public const BGP_MD5_MD5_OPTIONAL = 'MD5_OPTIONAL';
  
  public const BGP_MD5_MD5_REQUIRED = 'MD5_REQUIRED';
  
  public const BGP_MD5_MD5_UNSUPPORTED = 'MD5_UNSUPPORTED';
  protected $collection_key = 'bgpPeerAsnRanges';
  
  public $bgpMd5;
  protected $bgpPeerAsnRangesType = InterconnectAttachmentConfigurationConstraintsBgpPeerASNRange::class;
  protected $bgpPeerAsnRangesDataType = 'array';

  
  public function setBgpMd5($bgpMd5)
  {
    $this->bgpMd5 = $bgpMd5;
  }
  
  public function getBgpMd5()
  {
    return $this->bgpMd5;
  }
  
  public function setBgpPeerAsnRanges($bgpPeerAsnRanges)
  {
    $this->bgpPeerAsnRanges = $bgpPeerAsnRanges;
  }
  
  public function getBgpPeerAsnRanges()
  {
    return $this->bgpPeerAsnRanges;
  }
}


class_alias(InterconnectAttachmentConfigurationConstraints::class, 'Google_Service_Compute_InterconnectAttachmentConfigurationConstraints');

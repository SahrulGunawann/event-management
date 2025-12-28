<?php


namespace Google\Service\Compute;

class InterconnectAttachmentL2ForwardingGeneveHeader extends \Google\Model
{
  
  public $vni;

  
  public function setVni($vni)
  {
    $this->vni = $vni;
  }
  
  public function getVni()
  {
    return $this->vni;
  }
}


class_alias(InterconnectAttachmentL2ForwardingGeneveHeader::class, 'Google_Service_Compute_InterconnectAttachmentL2ForwardingGeneveHeader');

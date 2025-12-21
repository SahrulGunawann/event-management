<?php


namespace Google\Service\Compute;

class InterconnectAttachmentPrivateInfo extends \Google\Model
{
  
  public $tag8021q;

  
  public function setTag8021q($tag8021q)
  {
    $this->tag8021q = $tag8021q;
  }
  
  public function getTag8021q()
  {
    return $this->tag8021q;
  }
}


class_alias(InterconnectAttachmentPrivateInfo::class, 'Google_Service_Compute_InterconnectAttachmentPrivateInfo');

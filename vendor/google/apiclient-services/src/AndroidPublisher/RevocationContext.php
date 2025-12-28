<?php


namespace Google\Service\AndroidPublisher;

class RevocationContext extends \Google\Model
{
  protected $fullRefundType = RevocationContextFullRefund::class;
  protected $fullRefundDataType = '';
  protected $itemBasedRefundType = RevocationContextItemBasedRefund::class;
  protected $itemBasedRefundDataType = '';
  protected $proratedRefundType = RevocationContextProratedRefund::class;
  protected $proratedRefundDataType = '';

  
  public function setFullRefund(RevocationContextFullRefund $fullRefund)
  {
    $this->fullRefund = $fullRefund;
  }
  
  public function getFullRefund()
  {
    return $this->fullRefund;
  }
  
  public function setItemBasedRefund(RevocationContextItemBasedRefund $itemBasedRefund)
  {
    $this->itemBasedRefund = $itemBasedRefund;
  }
  
  public function getItemBasedRefund()
  {
    return $this->itemBasedRefund;
  }
  
  public function setProratedRefund(RevocationContextProratedRefund $proratedRefund)
  {
    $this->proratedRefund = $proratedRefund;
  }
  
  public function getProratedRefund()
  {
    return $this->proratedRefund;
  }
}


class_alias(RevocationContext::class, 'Google_Service_AndroidPublisher_RevocationContext');

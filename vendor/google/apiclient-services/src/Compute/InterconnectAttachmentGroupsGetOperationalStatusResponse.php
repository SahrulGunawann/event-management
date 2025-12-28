<?php


namespace Google\Service\Compute;

class InterconnectAttachmentGroupsGetOperationalStatusResponse extends \Google\Model
{
  
  public $etag;
  protected $resultType = InterconnectAttachmentGroupsOperationalStatus::class;
  protected $resultDataType = '';

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setResult(InterconnectAttachmentGroupsOperationalStatus $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(InterconnectAttachmentGroupsGetOperationalStatusResponse::class, 'Google_Service_Compute_InterconnectAttachmentGroupsGetOperationalStatusResponse');

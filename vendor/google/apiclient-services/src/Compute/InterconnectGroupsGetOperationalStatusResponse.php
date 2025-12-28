<?php


namespace Google\Service\Compute;

class InterconnectGroupsGetOperationalStatusResponse extends \Google\Model
{
  
  public $etag;
  protected $resultType = InterconnectGroupsOperationalStatus::class;
  protected $resultDataType = '';

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setResult(InterconnectGroupsOperationalStatus $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(InterconnectGroupsGetOperationalStatusResponse::class, 'Google_Service_Compute_InterconnectGroupsGetOperationalStatusResponse');

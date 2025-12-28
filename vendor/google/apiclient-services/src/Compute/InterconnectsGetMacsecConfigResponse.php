<?php


namespace Google\Service\Compute;

class InterconnectsGetMacsecConfigResponse extends \Google\Model
{
  
  public $etag;
  protected $resultType = InterconnectMacsecConfig::class;
  protected $resultDataType = '';

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setResult(InterconnectMacsecConfig $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(InterconnectsGetMacsecConfigResponse::class, 'Google_Service_Compute_InterconnectsGetMacsecConfigResponse');

<?php


namespace Google\Service\Vault;

class HeldVoiceQuery extends \Google\Collection
{
  protected $collection_key = 'coveredData';
  
  public $coveredData;

  
  public function setCoveredData($coveredData)
  {
    $this->coveredData = $coveredData;
  }
  
  public function getCoveredData()
  {
    return $this->coveredData;
  }
}


class_alias(HeldVoiceQuery::class, 'Google_Service_Vault_HeldVoiceQuery');

<?php


namespace Google\Service\ACMEDNS;

class AcmeChallengeSet extends \Google\Collection
{
  protected $collection_key = 'record';
  protected $recordType = AcmeTxtRecord::class;
  protected $recordDataType = 'array';

  
  public function setRecord($record)
  {
    $this->record = $record;
  }
  
  public function getRecord()
  {
    return $this->record;
  }
}


class_alias(AcmeChallengeSet::class, 'Google_Service_ACMEDNS_AcmeChallengeSet');

<?php


namespace Google\Service\AlertCenter;

class VoiceMisconfiguration extends \Google\Model
{
  
  public const ENTITY_TYPE_ENTITY_TYPE_UNSPECIFIED = 'ENTITY_TYPE_UNSPECIFIED';
  
  public const ENTITY_TYPE_AUTO_ATTENDANT = 'AUTO_ATTENDANT';
  
  public const ENTITY_TYPE_RING_GROUP = 'RING_GROUP';
  
  public $entityName;
  
  public $entityType;
  
  public $fixUri;
  protected $membersMisconfigurationType = TransferMisconfiguration::class;
  protected $membersMisconfigurationDataType = '';
  protected $transferMisconfigurationType = TransferMisconfiguration::class;
  protected $transferMisconfigurationDataType = '';
  protected $voicemailMisconfigurationType = VoicemailMisconfiguration::class;
  protected $voicemailMisconfigurationDataType = '';

  
  public function setEntityName($entityName)
  {
    $this->entityName = $entityName;
  }
  
  public function getEntityName()
  {
    return $this->entityName;
  }
  
  public function setEntityType($entityType)
  {
    $this->entityType = $entityType;
  }
  
  public function getEntityType()
  {
    return $this->entityType;
  }
  
  public function setFixUri($fixUri)
  {
    $this->fixUri = $fixUri;
  }
  
  public function getFixUri()
  {
    return $this->fixUri;
  }
  
  public function setMembersMisconfiguration(TransferMisconfiguration $membersMisconfiguration)
  {
    $this->membersMisconfiguration = $membersMisconfiguration;
  }
  
  public function getMembersMisconfiguration()
  {
    return $this->membersMisconfiguration;
  }
  
  public function setTransferMisconfiguration(TransferMisconfiguration $transferMisconfiguration)
  {
    $this->transferMisconfiguration = $transferMisconfiguration;
  }
  
  public function getTransferMisconfiguration()
  {
    return $this->transferMisconfiguration;
  }
  
  public function setVoicemailMisconfiguration(VoicemailMisconfiguration $voicemailMisconfiguration)
  {
    $this->voicemailMisconfiguration = $voicemailMisconfiguration;
  }
  
  public function getVoicemailMisconfiguration()
  {
    return $this->voicemailMisconfiguration;
  }
}


class_alias(VoiceMisconfiguration::class, 'Google_Service_AlertCenter_VoiceMisconfiguration');

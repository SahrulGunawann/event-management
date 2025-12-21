<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickCommonDocumentJustification extends \Google\Model
{
  
  public const REASON_UNKNOWN = 'UNKNOWN';
  
  public const REASON_TRENDING_IN_COLLABORATORS = 'TRENDING_IN_COLLABORATORS';
  
  public const REASON_TRENDING_IN_DOMAIN = 'TRENDING_IN_DOMAIN';
  
  public const REASON_FREQUENTLY_VIEWED = 'FREQUENTLY_VIEWED';
  
  public const REASON_FREQUENTLY_EDITED = 'FREQUENTLY_EDITED';
  
  public const REASON_NEW_UPDATES = 'NEW_UPDATES';
  
  public const REASON_NEW_COMMENTS = 'NEW_COMMENTS';
  
  public const REASON_EVENT_DESCRIPTION = 'EVENT_DESCRIPTION';
  
  public const REASON_EVENT_ATTACHMENT = 'EVENT_ATTACHMENT';
  
  public const REASON_EVENT_METADATA_ATTACHMENT = 'EVENT_METADATA_ATTACHMENT';
  
  public const REASON_MINED_DOCUMENT = 'MINED_DOCUMENT';
  
  public const REASON_NEW_MENTIONS = 'NEW_MENTIONS';
  
  public const REASON_NEW_SHARES = 'NEW_SHARES';
  
  public $justification;
  
  public $reason;

  
  public function setJustification($justification)
  {
    $this->justification = $justification;
  }
  
  public function getJustification()
  {
    return $this->justification;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(EnterpriseTopazSidekickCommonDocumentJustification::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickCommonDocumentJustification');

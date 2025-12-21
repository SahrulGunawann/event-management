<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickCommonDocument extends \Google\Model
{
  
  public const ACCESS_TYPE_UNKNOWN_ACCESS = 'UNKNOWN_ACCESS';
  
  public const ACCESS_TYPE_ALLOWED = 'ALLOWED';
  
  public const ACCESS_TYPE_NOT_ALLOWED = 'NOT_ALLOWED';
  
  public const PROVENANCE_UNKNOWN_PROVENANCE = 'UNKNOWN_PROVENANCE';
  
  public const PROVENANCE_CALENDAR_DESCRIPTION = 'CALENDAR_DESCRIPTION';
  
  public const PROVENANCE_CALENDAR_ATTACHMENT = 'CALENDAR_ATTACHMENT';
  
  public const PROVENANCE_MINED = 'MINED';
  
  public const PROVENANCE_CALENDAR_ASSIST_ATTACHMENT = 'CALENDAR_ASSIST_ATTACHMENT';
  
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
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_DOCUMENT = 'DOCUMENT';
  
  public const TYPE_PRESENTATION = 'PRESENTATION';
  
  public const TYPE_SPREADSHEET = 'SPREADSHEET';
  
  public const TYPE_PDF = 'PDF';
  
  public const TYPE_IMAGE = 'IMAGE';
  
  public const TYPE_BINARY_BLOB = 'BINARY_BLOB';
  
  public const TYPE_FUSION_TABLE = 'FUSION_TABLE';
  
  public const TYPE_FOLDER = 'FOLDER';
  
  public const TYPE_DRAWING = 'DRAWING';
  
  public const TYPE_VIDEO = 'VIDEO';
  
  public const TYPE_FORM = 'FORM';
  
  public const TYPE_LINK_URL = 'LINK_URL';
  
  public const TYPE_LINK_GO = 'LINK_GO';
  
  public const TYPE_LINK_GOO_GL = 'LINK_GOO_GL';
  
  public const TYPE_LINK_BIT_LY = 'LINK_BIT_LY';
  
  public const TYPE_LINK_GMAIL = 'LINK_GMAIL';
  
  public const TYPE_LINK_MAILTO = 'LINK_MAILTO';
  
  public const TYPE_VIDEO_YOUTUBE = 'VIDEO_YOUTUBE';
  
  public const TYPE_VIDEO_LIVE = 'VIDEO_LIVE';
  
  public const TYPE_GROUPS = 'GROUPS';
  
  public const TYPE_NEWS = 'NEWS';
  
  public const TYPE_SITES = 'SITES';
  
  public const TYPE_HANGOUT = 'HANGOUT';
  
  public const TYPE_AUDIO = 'AUDIO';
  
  public const TYPE_MS_WORD = 'MS_WORD';
  public const TYPE_MS_POWERPOINT = 'MS_POWERPOINT';
  public const TYPE_MS_EXCEL = 'MS_EXCEL';
  public const TYPE_MS_OUTLOOK = 'MS_OUTLOOK';
  
  public $accessType;
  protected $debugInfoType = EnterpriseTopazSidekickCommonDebugInfo::class;
  protected $debugInfoDataType = '';
  
  public $documentId;
  protected $driveDocumentMetadataType = EnterpriseTopazSidekickCommonDocumentDriveDocumentMetadata::class;
  protected $driveDocumentMetadataDataType = '';
  
  public $genericUrl;
  protected $justificationType = EnterpriseTopazSidekickCommonDocumentJustification::class;
  protected $justificationDataType = '';
  
  public $mimeType;
  
  public $provenance;
  
  public $reason;
  
  public $snippet;
  
  public $thumbnailUrl;
  
  public $title;
  
  public $type;
  
  public $url;

  
  public function setAccessType($accessType)
  {
    $this->accessType = $accessType;
  }
  
  public function getAccessType()
  {
    return $this->accessType;
  }
  
  public function setDebugInfo(EnterpriseTopazSidekickCommonDebugInfo $debugInfo)
  {
    $this->debugInfo = $debugInfo;
  }
  
  public function getDebugInfo()
  {
    return $this->debugInfo;
  }
  
  public function setDocumentId($documentId)
  {
    $this->documentId = $documentId;
  }
  
  public function getDocumentId()
  {
    return $this->documentId;
  }
  
  public function setDriveDocumentMetadata(EnterpriseTopazSidekickCommonDocumentDriveDocumentMetadata $driveDocumentMetadata)
  {
    $this->driveDocumentMetadata = $driveDocumentMetadata;
  }
  
  public function getDriveDocumentMetadata()
  {
    return $this->driveDocumentMetadata;
  }
  
  public function setGenericUrl($genericUrl)
  {
    $this->genericUrl = $genericUrl;
  }
  
  public function getGenericUrl()
  {
    return $this->genericUrl;
  }
  
  public function setJustification(EnterpriseTopazSidekickCommonDocumentJustification $justification)
  {
    $this->justification = $justification;
  }
  
  public function getJustification()
  {
    return $this->justification;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setProvenance($provenance)
  {
    $this->provenance = $provenance;
  }
  
  public function getProvenance()
  {
    return $this->provenance;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setSnippet($snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
  
  public function setThumbnailUrl($thumbnailUrl)
  {
    $this->thumbnailUrl = $thumbnailUrl;
  }
  
  public function getThumbnailUrl()
  {
    return $this->thumbnailUrl;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(EnterpriseTopazSidekickCommonDocument::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickCommonDocument');

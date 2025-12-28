<?php


namespace Google\Service\Vault;

class Export extends \Google\Model
{
  
  public const STATUS_EXPORT_STATUS_UNSPECIFIED = 'EXPORT_STATUS_UNSPECIFIED';
  
  public const STATUS_COMPLETED = 'COMPLETED';
  
  public const STATUS_FAILED = 'FAILED';
  
  public const STATUS_IN_PROGRESS = 'IN_PROGRESS';
  protected $cloudStorageSinkType = CloudStorageSink::class;
  protected $cloudStorageSinkDataType = '';
  
  public $createTime;
  protected $exportOptionsType = ExportOptions::class;
  protected $exportOptionsDataType = '';
  
  public $id;
  
  public $matterId;
  
  public $name;
  
  public $parentExportId;
  protected $queryType = Query::class;
  protected $queryDataType = '';
  protected $requesterType = UserInfo::class;
  protected $requesterDataType = '';
  protected $statsType = ExportStats::class;
  protected $statsDataType = '';
  
  public $status;

  
  public function setCloudStorageSink(CloudStorageSink $cloudStorageSink)
  {
    $this->cloudStorageSink = $cloudStorageSink;
  }
  
  public function getCloudStorageSink()
  {
    return $this->cloudStorageSink;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setExportOptions(ExportOptions $exportOptions)
  {
    $this->exportOptions = $exportOptions;
  }
  
  public function getExportOptions()
  {
    return $this->exportOptions;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMatterId($matterId)
  {
    $this->matterId = $matterId;
  }
  
  public function getMatterId()
  {
    return $this->matterId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParentExportId($parentExportId)
  {
    $this->parentExportId = $parentExportId;
  }
  
  public function getParentExportId()
  {
    return $this->parentExportId;
  }
  
  public function setQuery(Query $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setRequester(UserInfo $requester)
  {
    $this->requester = $requester;
  }
  
  public function getRequester()
  {
    return $this->requester;
  }
  
  public function setStats(ExportStats $stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(Export::class, 'Google_Service_Vault_Export');

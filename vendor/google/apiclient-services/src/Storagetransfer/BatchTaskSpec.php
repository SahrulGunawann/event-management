<?php


namespace Google\Service\Storagetransfer;

class BatchTaskSpec extends \Google\Model
{
  protected $deleteObjectTaskSpecType = DeleteObjectTaskSpec::class;
  protected $deleteObjectTaskSpecDataType = '';
  protected $listTaskSpecType = ListTaskSpec::class;
  protected $listTaskSpecDataType = '';
  protected $metadataTaskSpecType = MetadataTaskSpec::class;
  protected $metadataTaskSpecDataType = '';

  
  public function setDeleteObjectTaskSpec(DeleteObjectTaskSpec $deleteObjectTaskSpec)
  {
    $this->deleteObjectTaskSpec = $deleteObjectTaskSpec;
  }
  
  public function getDeleteObjectTaskSpec()
  {
    return $this->deleteObjectTaskSpec;
  }
  
  public function setListTaskSpec(ListTaskSpec $listTaskSpec)
  {
    $this->listTaskSpec = $listTaskSpec;
  }
  
  public function getListTaskSpec()
  {
    return $this->listTaskSpec;
  }
  
  public function setMetadataTaskSpec(MetadataTaskSpec $metadataTaskSpec)
  {
    $this->metadataTaskSpec = $metadataTaskSpec;
  }
  
  public function getMetadataTaskSpec()
  {
    return $this->metadataTaskSpec;
  }
}


class_alias(BatchTaskSpec::class, 'Google_Service_Storagetransfer_BatchTaskSpec');

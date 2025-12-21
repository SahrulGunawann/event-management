<?php


namespace Google\Service\Dataflow;

class SourceFork extends \Google\Model
{
  protected $primaryType = SourceSplitShard::class;
  protected $primaryDataType = '';
  protected $primarySourceType = DerivedSource::class;
  protected $primarySourceDataType = '';
  protected $residualType = SourceSplitShard::class;
  protected $residualDataType = '';
  protected $residualSourceType = DerivedSource::class;
  protected $residualSourceDataType = '';

  
  public function setPrimary(SourceSplitShard $primary)
  {
    $this->primary = $primary;
  }
  
  public function getPrimary()
  {
    return $this->primary;
  }
  
  public function setPrimarySource(DerivedSource $primarySource)
  {
    $this->primarySource = $primarySource;
  }
  
  public function getPrimarySource()
  {
    return $this->primarySource;
  }
  
  public function setResidual(SourceSplitShard $residual)
  {
    $this->residual = $residual;
  }
  
  public function getResidual()
  {
    return $this->residual;
  }
  
  public function setResidualSource(DerivedSource $residualSource)
  {
    $this->residualSource = $residualSource;
  }
  
  public function getResidualSource()
  {
    return $this->residualSource;
  }
}


class_alias(SourceFork::class, 'Google_Service_Dataflow_SourceFork');

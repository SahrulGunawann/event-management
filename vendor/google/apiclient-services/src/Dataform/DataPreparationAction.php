<?php


namespace Google\Service\Dataform;

class DataPreparationAction extends \Google\Model
{
  protected $contentsSqlType = ActionSqlDefinition::class;
  protected $contentsSqlDataType = '';
  
  public $contentsYaml;
  
  public $generatedSql;
  
  public $jobId;

  
  public function setContentsSql(ActionSqlDefinition $contentsSql)
  {
    $this->contentsSql = $contentsSql;
  }
  
  public function getContentsSql()
  {
    return $this->contentsSql;
  }
  
  public function setContentsYaml($contentsYaml)
  {
    $this->contentsYaml = $contentsYaml;
  }
  
  public function getContentsYaml()
  {
    return $this->contentsYaml;
  }
  
  public function setGeneratedSql($generatedSql)
  {
    $this->generatedSql = $generatedSql;
  }
  
  public function getGeneratedSql()
  {
    return $this->generatedSql;
  }
  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
}


class_alias(DataPreparationAction::class, 'Google_Service_Dataform_DataPreparationAction');

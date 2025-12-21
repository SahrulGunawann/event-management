<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1Content extends \Google\Model
{
  
  public $createTime;
  
  public $dataText;
  
  public $description;
  
  public $labels;
  
  public $name;
  protected $notebookType = GoogleCloudDataplexV1ContentNotebook::class;
  protected $notebookDataType = '';
  
  public $path;
  protected $sqlScriptType = GoogleCloudDataplexV1ContentSqlScript::class;
  protected $sqlScriptDataType = '';
  
  public $uid;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataText($dataText)
  {
    $this->dataText = $dataText;
  }
  
  public function getDataText()
  {
    return $this->dataText;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotebook(GoogleCloudDataplexV1ContentNotebook $notebook)
  {
    $this->notebook = $notebook;
  }
  
  public function getNotebook()
  {
    return $this->notebook;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setSqlScript(GoogleCloudDataplexV1ContentSqlScript $sqlScript)
  {
    $this->sqlScript = $sqlScript;
  }
  
  public function getSqlScript()
  {
    return $this->sqlScript;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudDataplexV1Content::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1Content');

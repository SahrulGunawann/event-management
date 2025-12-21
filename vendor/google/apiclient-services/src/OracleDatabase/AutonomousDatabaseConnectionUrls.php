<?php


namespace Google\Service\OracleDatabase;

class AutonomousDatabaseConnectionUrls extends \Google\Model
{
  
  public $apexUri;
  
  public $databaseTransformsUri;
  
  public $graphStudioUri;
  
  public $machineLearningNotebookUri;
  
  public $machineLearningUserManagementUri;
  
  public $mongoDbUri;
  
  public $ordsUri;
  
  public $sqlDevWebUri;

  
  public function setApexUri($apexUri)
  {
    $this->apexUri = $apexUri;
  }
  
  public function getApexUri()
  {
    return $this->apexUri;
  }
  
  public function setDatabaseTransformsUri($databaseTransformsUri)
  {
    $this->databaseTransformsUri = $databaseTransformsUri;
  }
  
  public function getDatabaseTransformsUri()
  {
    return $this->databaseTransformsUri;
  }
  
  public function setGraphStudioUri($graphStudioUri)
  {
    $this->graphStudioUri = $graphStudioUri;
  }
  
  public function getGraphStudioUri()
  {
    return $this->graphStudioUri;
  }
  
  public function setMachineLearningNotebookUri($machineLearningNotebookUri)
  {
    $this->machineLearningNotebookUri = $machineLearningNotebookUri;
  }
  
  public function getMachineLearningNotebookUri()
  {
    return $this->machineLearningNotebookUri;
  }
  
  public function setMachineLearningUserManagementUri($machineLearningUserManagementUri)
  {
    $this->machineLearningUserManagementUri = $machineLearningUserManagementUri;
  }
  
  public function getMachineLearningUserManagementUri()
  {
    return $this->machineLearningUserManagementUri;
  }
  
  public function setMongoDbUri($mongoDbUri)
  {
    $this->mongoDbUri = $mongoDbUri;
  }
  
  public function getMongoDbUri()
  {
    return $this->mongoDbUri;
  }
  
  public function setOrdsUri($ordsUri)
  {
    $this->ordsUri = $ordsUri;
  }
  
  public function getOrdsUri()
  {
    return $this->ordsUri;
  }
  
  public function setSqlDevWebUri($sqlDevWebUri)
  {
    $this->sqlDevWebUri = $sqlDevWebUri;
  }
  
  public function getSqlDevWebUri()
  {
    return $this->sqlDevWebUri;
  }
}


class_alias(AutonomousDatabaseConnectionUrls::class, 'Google_Service_OracleDatabase_AutonomousDatabaseConnectionUrls');

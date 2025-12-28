<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataDocumentationResultTableResult extends \Google\Collection
{
  protected $collection_key = 'queries';
  
  public $name;
  
  public $overview;
  protected $queriesType = GoogleCloudDataplexV1DataDocumentationResultQuery::class;
  protected $queriesDataType = 'array';
  protected $schemaType = GoogleCloudDataplexV1DataDocumentationResultSchema::class;
  protected $schemaDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOverview($overview)
  {
    $this->overview = $overview;
  }
  
  public function getOverview()
  {
    return $this->overview;
  }
  
  public function setQueries($queries)
  {
    $this->queries = $queries;
  }
  
  public function getQueries()
  {
    return $this->queries;
  }
  
  public function setSchema(GoogleCloudDataplexV1DataDocumentationResultSchema $schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
}


class_alias(GoogleCloudDataplexV1DataDocumentationResultTableResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataDocumentationResultTableResult');

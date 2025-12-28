<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Tool extends \Google\Collection
{
  protected $collection_key = 'functionDeclarations';
  protected $codeExecutionType = GoogleCloudAiplatformV1ToolCodeExecution::class;
  protected $codeExecutionDataType = '';
  protected $computerUseType = GoogleCloudAiplatformV1ToolComputerUse::class;
  protected $computerUseDataType = '';
  protected $enterpriseWebSearchType = GoogleCloudAiplatformV1EnterpriseWebSearch::class;
  protected $enterpriseWebSearchDataType = '';
  protected $functionDeclarationsType = GoogleCloudAiplatformV1FunctionDeclaration::class;
  protected $functionDeclarationsDataType = 'array';
  protected $googleMapsType = GoogleCloudAiplatformV1GoogleMaps::class;
  protected $googleMapsDataType = '';
  protected $googleSearchType = GoogleCloudAiplatformV1ToolGoogleSearch::class;
  protected $googleSearchDataType = '';
  protected $googleSearchRetrievalType = GoogleCloudAiplatformV1GoogleSearchRetrieval::class;
  protected $googleSearchRetrievalDataType = '';
  protected $retrievalType = GoogleCloudAiplatformV1Retrieval::class;
  protected $retrievalDataType = '';
  protected $urlContextType = GoogleCloudAiplatformV1UrlContext::class;
  protected $urlContextDataType = '';

  
  public function setCodeExecution(GoogleCloudAiplatformV1ToolCodeExecution $codeExecution)
  {
    $this->codeExecution = $codeExecution;
  }
  
  public function getCodeExecution()
  {
    return $this->codeExecution;
  }
  
  public function setComputerUse(GoogleCloudAiplatformV1ToolComputerUse $computerUse)
  {
    $this->computerUse = $computerUse;
  }
  
  public function getComputerUse()
  {
    return $this->computerUse;
  }
  
  public function setEnterpriseWebSearch(GoogleCloudAiplatformV1EnterpriseWebSearch $enterpriseWebSearch)
  {
    $this->enterpriseWebSearch = $enterpriseWebSearch;
  }
  
  public function getEnterpriseWebSearch()
  {
    return $this->enterpriseWebSearch;
  }
  
  public function setFunctionDeclarations($functionDeclarations)
  {
    $this->functionDeclarations = $functionDeclarations;
  }
  
  public function getFunctionDeclarations()
  {
    return $this->functionDeclarations;
  }
  
  public function setGoogleMaps(GoogleCloudAiplatformV1GoogleMaps $googleMaps)
  {
    $this->googleMaps = $googleMaps;
  }
  
  public function getGoogleMaps()
  {
    return $this->googleMaps;
  }
  
  public function setGoogleSearch(GoogleCloudAiplatformV1ToolGoogleSearch $googleSearch)
  {
    $this->googleSearch = $googleSearch;
  }
  
  public function getGoogleSearch()
  {
    return $this->googleSearch;
  }
  
  public function setGoogleSearchRetrieval(GoogleCloudAiplatformV1GoogleSearchRetrieval $googleSearchRetrieval)
  {
    $this->googleSearchRetrieval = $googleSearchRetrieval;
  }
  
  public function getGoogleSearchRetrieval()
  {
    return $this->googleSearchRetrieval;
  }
  
  public function setRetrieval(GoogleCloudAiplatformV1Retrieval $retrieval)
  {
    $this->retrieval = $retrieval;
  }
  
  public function getRetrieval()
  {
    return $this->retrieval;
  }
  
  public function setUrlContext(GoogleCloudAiplatformV1UrlContext $urlContext)
  {
    $this->urlContext = $urlContext;
  }
  
  public function getUrlContext()
  {
    return $this->urlContext;
  }
}


class_alias(GoogleCloudAiplatformV1Tool::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Tool');

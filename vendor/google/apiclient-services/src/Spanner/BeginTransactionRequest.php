<?php


namespace Google\Service\Spanner;

class BeginTransactionRequest extends \Google\Model
{
  protected $mutationKeyType = Mutation::class;
  protected $mutationKeyDataType = '';
  protected $optionsType = TransactionOptions::class;
  protected $optionsDataType = '';
  protected $requestOptionsType = RequestOptions::class;
  protected $requestOptionsDataType = '';

  
  public function setMutationKey(Mutation $mutationKey)
  {
    $this->mutationKey = $mutationKey;
  }
  
  public function getMutationKey()
  {
    return $this->mutationKey;
  }
  
  public function setOptions(TransactionOptions $options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setRequestOptions(RequestOptions $requestOptions)
  {
    $this->requestOptions = $requestOptions;
  }
  
  public function getRequestOptions()
  {
    return $this->requestOptions;
  }
}


class_alias(BeginTransactionRequest::class, 'Google_Service_Spanner_BeginTransactionRequest');

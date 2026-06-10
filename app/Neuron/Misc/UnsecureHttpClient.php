<?php

namespace App\Neuron\Misc;

use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;
use NeuronAI\HttpClient\GuzzleHttpClient;
use NeuronAI\HttpClient\HttpRequest;
use Psr\Http\Message\ResponseInterface;

class UnsecureHttpClient extends GuzzleHttpClient
{
    /**
     * Override runRequest to force disable SSL verification for local Windows development
     */
    public function runRequest(HttpRequest $request, array $options, Client $client): ResponseInterface
    {
        // Force disable SSL verification
        $options[RequestOptions::VERIFY] = false;

        return parent::runRequest($request, $options, $client);
    }
}

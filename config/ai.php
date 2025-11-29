<?php
/**
 * AI Configuration for OpenRouter
 */

class AIConfig {
    // OpenRouter API Key
    const API_KEY = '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';
    
    // OpenRouter API Endpoint
    const API_URL = 'https://openrouter.ai/api/v1/chat/completions';
    
    // Free model to use - try multiple options
    // Primary model (working models based on testing)
    const MODEL = 'mistralai/mistral-7b-instruct:free';
    
    // Alternative free models if the above doesn't work:
    // 'qwen/qwen-2-7b-instruct:free'
    // 'meta-llama/llama-3.2-3b-instruct:free'
    // 'google/gemini-flash-1.5-8b:free'
    
    // Max tokens for responses
    const MAX_TOKENS = 500;
    
    // Temperature for creativity (0.0 to 1.0)
    const TEMPERATURE = 0.7;
}


#!/bin/bash

# Server Status Checker
echo "🔍 Checking Server Status..."
echo ""

# Check Development Server (Port 8000)
echo "🛠️  Development Server (Port 8000):"
if curl -s -o /dev/null -w "%{http_code}" http://localhost:8000 | grep -q "200"; then
    echo "   ✅ Running - http://localhost:8000"
else
    echo "   ❌ Not running"
fi

# Check Production Server (Port 8001)
echo "🚀 Production Server (Port 8001):"
if curl -s -o /dev/null -w "%{http_code}" http://localhost:8001 | grep -q "200"; then
    echo "   ✅ Running - http://localhost:8001"
else
    echo "   ❌ Not running"
fi

echo ""
echo "📊 Environment Information:"
echo "   Development: Debug enabled, Hot reload, Development assets"
echo "   Production:  Debug disabled, Optimized assets, Cached configs"
echo ""
echo "🔄 To switch environments:"
echo "   Development: ./run-development.sh"
echo "   Production:  ./run-production.sh"

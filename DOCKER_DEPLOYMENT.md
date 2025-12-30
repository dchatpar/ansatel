# Docker Deployment Guide for Ansatel Modern Website

## ✅ Project is Self-Contained

**YES**, the entire project is self-contained in the `ansatel-modern` directory. All components, assets, and dependencies are within this folder:

### Directory Structure:
```
ansatel-modern/
├── src/                    # All source code (components, pages, lib)
├── public/                 # All static assets (images, PDFs, etc.)
├── node_modules/           # Dependencies (will be installed during build)
├── package.json            # Dependencies list
├── Dockerfile              # Docker build instructions
├── docker-compose.yml      # Docker orchestration
└── .dockerignore           # Files to exclude from Docker build
```

### ✅ No External Dependencies
- All images are in `/public/images/`
- All components are in `/src/`
- All data files are in `/src/lib/`
- No references to parent directories (`../..`)

---

## 🐳 Docker Deployment Options

### Option 1: Build and Run with Docker Compose (Recommended)

```bash
# Navigate to project directory
cd C:\Users\dchat\Documents\ansatel\ansatel-modern

# Build and start the container
docker-compose up -d --build

# View logs
docker-compose logs -f

# Stop the container
docker-compose down
```

### Option 2: Build and Run with Docker CLI

```bash
# Build the image
docker build -t ansatel-modern:latest .

# Run the container
docker run -d \
  --name ansatel-web \
  -p 3000:3000 \
  --restart unless-stopped \
  ansatel-modern:latest

# View logs
docker logs -f ansatel-web

# Stop and remove
docker stop ansatel-web
docker rm ansatel-web
```

---

## 📦 Sending to Docker Server

### Method 1: Save and Transfer Image

```bash
# Build the image
docker build -t ansatel-modern:latest .

# Save image to tar file
docker save ansatel-modern:latest > ansatel-modern.tar

# Transfer to server (using scp, ftp, or any method)
# Then on the server:
docker load < ansatel-modern.tar
docker run -d -p 3000:3000 --name ansatel-web ansatel-modern:latest
```

### Method 2: Zip and Send Source Code

```bash
# Create a zip of the entire directory
# Make sure to exclude node_modules and .next folders

# On Windows PowerShell:
Compress-Archive -Path "C:\Users\dchat\Documents\ansatel\ansatel-modern\*" `
  -DestinationPath "ansatel-modern.zip" `
  -Force

# Transfer ansatel-modern.zip to your server
# On the server, unzip and run:
unzip ansatel-modern.zip -d ansatel-modern
cd ansatel-modern
docker-compose up -d --build
```

### Method 3: Push to Docker Registry

```bash
# Tag the image
docker tag ansatel-modern:latest your-registry.com/ansatel-modern:latest

# Push to registry
docker push your-registry.com/ansatel-modern:latest

# On server, pull and run
docker pull your-registry.com/ansatel-modern:latest
docker run -d -p 3000:3000 your-registry.com/ansatel-modern:latest
```

---

## 🔧 Configuration

### Environment Variables (Optional)

Create a `.env.production` file if needed:

```env
NODE_ENV=production
NEXT_TELEMETRY_DISABLED=1
PORT=3000
```

### Port Configuration

The application runs on port **3000** by default. To change:

**In docker-compose.yml:**
```yaml
ports:
  - "8080:3000"  # Maps server port 8080 to container port 3000
```

**In Dockerfile:**
```dockerfile
ENV PORT 3000
EXPOSE 3000
```

---

## 📊 Build Optimization

The Dockerfile uses **multi-stage builds** for:
- ✅ Smaller image size (~150MB vs ~1GB)
- ✅ Faster deployment
- ✅ Better security (no dev dependencies)
- ✅ Production-optimized build

### Build Stages:
1. **deps**: Install dependencies
2. **builder**: Build the Next.js app
3. **runner**: Production runtime (smallest)

---

## 🚀 Deployment Checklist

- [x] All files are in `ansatel-modern` directory
- [x] No external dependencies
- [x] Dockerfile created
- [x] docker-compose.yml created
- [x] .dockerignore created
- [x] next.config.js updated with `output: 'standalone'`
- [x] Ready to zip and deploy

---

## 📝 Quick Commands

```bash
# Build
docker-compose build

# Start
docker-compose up -d

# View logs
docker-compose logs -f ansatel-web

# Restart
docker-compose restart

# Stop
docker-compose down

# Remove everything (including volumes)
docker-compose down -v

# Check status
docker-compose ps
```

---

## 🌐 Access the Website

After deployment:
- **Local**: http://localhost:3000
- **Server**: http://your-server-ip:3000

---

## 💡 Production Tips

1. **Use a reverse proxy** (Nginx/Traefik) for:
   - SSL/HTTPS
   - Domain mapping
   - Load balancing

2. **Set up health checks** (already configured in docker-compose.yml)

3. **Monitor logs**:
   ```bash
   docker-compose logs -f --tail=100
   ```

4. **Update deployment**:
   ```bash
   docker-compose pull
   docker-compose up -d --force-recreate
   ```

---

## ✅ Summary

**YES, you can zip the entire `ansatel-modern` directory and send it to your Docker server!**

Everything needed is self-contained:
- All source code
- All images and assets
- All configuration files
- Docker setup files

No external dependencies or references outside the directory.

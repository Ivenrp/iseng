# Makefile for the Shape Collision Game

# Compiler and flags
CXX = g++
CXXFLAGS = -std=c++17 -Wall -g

# Source files
SRCS = main.cpp Circle.cpp Rectangle.cpp Triangle.cpp

# Object files
OBJS = $(SRCS:.cpp=.o)

# Executable name
EXEC = shape_game

# SFML Libraries
# For Linux, you might use: LDFLAGS = -lsfml-graphics -lsfml-window -lsfml-system
# For macOS with Homebrew, this should work:
LDFLAGS = -lsfml-graphics -lsfml-window -lsfml-system

# Default target
all: $(EXEC)

# Linking the executable
$(EXEC): $(OBJS)
	$(CXX) $(CXXFLAGS) -o $(EXEC) $(OBJS) $(LDFLAGS)

# Compiling source files to object files
%.o: %.cpp
	$(CXX) $(CXXFLAGS) -c $< -o $@

# Clean up build files
clean:
	rm -f $(OBJS) $(EXEC)

# Phony targets
.PHONY: all clean
